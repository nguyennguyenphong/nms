<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Middleware;

use App\Models\RoleUser;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the currently authenticated admin account is still active and not locked.
 */
class EnsureAdminAccountActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();

        if (! $user instanceof User) {
            return $next($request);
        }

        $isLocked = $user->locked_until !== null && $user->locked_until->isFuture();
        $isInactive = ! $user->is_active || $user->deleted_at !== null;
        $hasRoleHistory = RoleUser::withTrashed()->where('user_id', $user->id)->exists();
        $lostAllRoles = $hasRoleHistory && ! $user->roles()->exists();

        if (! $isLocked && ! $isInactive && ! $lostAllRoles) {
            return $next($request);
        }

        $message = $isLocked
            ? __('admin.validation.accountLocked', [
                'minutes' => max(1, (int) ceil(now()->diffInMinutes($user->locked_until, false))),
            ])
            : ($lostAllRoles
                ? __('admin.validation.accessDenied')
                : __('admin.validation.accountInactive'));

        Auth::guard('admin')->logout();

        $locale = app()->getLocale();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $message,
                'redirect' => route('admin.auth.login'),
            ], 401);
        }

        return redirect()->route('admin.auth.login')->with([
            'type' => 'error',
            'message' => $message,
        ]);
    }
}
