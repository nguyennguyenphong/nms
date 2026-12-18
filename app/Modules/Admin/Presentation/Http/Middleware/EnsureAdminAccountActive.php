<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\RoleUser;
use App\Models\User;
use App\Modules\Admin\Application\Services\UserSession\UserSessionGuardService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the currently authenticated admin account and session are active and safe.
 */
class EnsureAdminAccountActive
{
    public function __construct(
        private readonly UserSessionGuardService $sessionGuard,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();
        $failureMessage = $user instanceof User ? $this->resolveFailureMessage($request, $user) : null;

        if ($failureMessage === null) {
            return $next($request);
        }

        Auth::guard('admin')->logout();

        $locale = app()->getLocale();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $failureMessage,
                'redirect' => route('admin.auth.login'),
            ], 401);
        }

        return redirect()->route('admin.auth.login')->with([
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

        $isInactive = ! $user->is_active || $user->deleted_at !== null;
        $hasRoleHistory = RoleUser::withTrashed()->where('user_id', $user->id)->exists();
        $lostAllRoles = $hasRoleHistory && ! $user->roles()->exists();

        if ($isInactive || $lostAllRoles) {
            return $lostAllRoles
                ? __('admin.validation.accessDenied')
                : __('admin.validation.accountInactive');
        }

        return $this->sessionGuard->validateAndTrack($request, $user)
            ? null
            : __('admin.userSessions.suspiciousRevoked');
    }
}
