<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\User;
use App\Modules\Admin\Application\Services\UserSession\UserSessionGuardService;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the currently authenticated admin account, role eligibility, and session
 * remain active and authorized on every single request.
 */
class EnsureAdminAccountActive
{
    public function __construct(
        private readonly UserSessionGuardService $sessionGuard,
        private readonly AdminAuthorizationService $authService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();
        $failureMessage = $user instanceof User ? $this->resolveFailureMessage($request, $user) : null;

        if ($failureMessage === null) {
            return $next($request);
        }

        $loginUrl = SafeRedirectResolver::buildLoginRedirectUrl($request, 'admin.auth.login', 'session_revoked');

        Auth::guard('admin')->logout();

        $locale = app()->getLocale();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $failureMessage,
                'redirect' => $loginUrl,
            ], 401);
        }

        return redirect()->to($loginUrl)->with([
            'type' => 'error',
            'message' => $failureMessage,
        ]);
    }

    private function resolveFailureMessage(Request $request, User $user): ?string
    {
        if ($user->locked_until !== null && $user->locked_until->isFuture()) {
            return __('admin.validation.accountLocked', [
                'minutes' => max(1, (int) ceil(now()->diffInMinutes($user->locked_until, false))),
            ]);
        }

        if (! $user->is_active || $user->deleted_at !== null) {
            return __('admin.validation.accountInactive');
        }

        if (! $this->authService->canAuthenticateAdmin($user)) {
            return __('admin.validation.accessDenied');
        }

        return $this->sessionGuard->validateAndTrack($request, $user)
            ? null
            : __('admin.userSessions.suspiciousRevoked');
    }
}
