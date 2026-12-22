<?php

namespace App\Modules\Common\Presentation\Http\Middleware;

use App\Models\User;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware enforcing session inactivity timeout for administrative and management roles.
 * Users with 'client' and 'buddhist' roles are exempt from this timeout.
 */
class SessionInactivityTimeoutMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::guard('admin')->user() ?? Auth::guard('web')->user() ?? $request->user();

        if (! $user || $this->isExemptFromTimeout($user)) {
            return $next($request);
        }

        $timeout = (int) config('admin.session_timeout', 900);
        $lastActivity = session('admin_last_activity_time');

        if ($lastActivity && (time() - $lastActivity > $timeout)) {
            return $this->handleExpiredSession($request);
        }

        session(['admin_last_activity_time' => time()]);

        return $next($request);
    }

    private function handleExpiredSession(Request $request): Response
    {
        $loginUrl = SafeRedirectResolver::buildLoginRedirectUrl($request, 'admin.auth.login', 'timeout');

        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();

        $locale = app()->getLocale();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        $message = __('admin.messages.sessionExpired');

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $message,
                'redirect' => $loginUrl,
            ], 401);
        }

        return redirect()->to($loginUrl)->with([
            'type' => 'warning',
            'message' => $message,
        ]);
    }

    /**
     * Determine whether the given user is exempt from automatic session timeout.
     * Users with 'client' and 'buddhist' roles only are exempt, while admin and staff roles are subject to timeout.
     */
    protected function isExemptFromTimeout(User $user): bool
    {
        // Users accessing the admin guard are never exempt
        if (Auth::guard('admin')->check()) {
            return false;
        }

        // Role identifiers are numeric primary keys; authorization uses stable role names.
        $roles = $user->roles()
            ->pluck('role_name')
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->filter()
            ->unique();

        // If user has no roles, default to not exempt if they have an active user record
        if ($roles->isEmpty()) {
            return false;
        }

        $exemptRoles = ['client', 'buddhist'];

        // Exempt if all assigned roles are within the exempt list (client/buddhist)
        return $roles->every(fn ($role) => in_array($role, $exemptRoles, true));
    }
}
