<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use App\Models\UserSession;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class AccountSecurityController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();
        $currentSessionId = $request->session()->getId();

        $sessions = [];
        if (Schema::hasTable('user_sessions')) {
            $sessions = UserSession::query()
                ->where('user_id', $user->id)
                ->whereNull('revoked_at')
                ->orderByDesc('last_activity')
                ->limit(10)
                ->get(['id', 'ip_address', 'user_agent', 'last_activity', 'created_at'])
                ->map(static fn (UserSession $session): array => [
                    'id' => (string) $session->id,
                    'ip_address' => $session->ip_address,
                    'user_agent' => $session->user_agent,
                    'is_current' => (string) $session->id === $currentSessionId,
                    'last_activity' => is_numeric($session->last_activity)
                        ? DateTimeHelper::formatNullableDateTime(Carbon::createFromTimestamp((int) $session->last_activity))
                        : DateTimeHelper::formatNullableDateTime($session->last_activity),
                    'created_at' => DateTimeHelper::formatNullableDateTime($session->created_at),
                    'revoke_url' => route('admin.account.security.sessions.revoke', ['sessionId' => (string) $session->id]),
                ])
                ->values()
                ->all();
        }

        return Inertia::render('admin/account/security', [
            'account' => [
                'username' => $user->username,
                'email' => $user->email,
                'two_factor_enabled' => (bool) $user->two_factor_enabled,
                'last_login_at' => DateTimeHelper::formatNullableDateTime($user->last_login_at),
                'last_login_ip' => $user->last_login_ip,
            ],
            'sessions' => $sessions,
            'urls' => [
                'dashboard' => route('admin.dashboard.index'),
                'settings' => route('admin.account.settings'),
                'updatePassword' => route('admin.account.security.password'),
                'toggleTwoFactor' => route('admin.account.security.two-factor'),
            ],
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password:admin'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if (Hash::check((string) $validated['password'], (string) $user->password)) {
            return back()->withErrors([
                'password' => trans('admin.accountSecurity.passwordMustDiffer'),
            ]);
        }

        try {
            DB::transaction(static function () use ($user, $validated): void {
                $user->forceFill([
                    'password' => Hash::make((string) $validated['password']),
                    'updated_by' => $user->id,
                ])->save();
            });

            $request->session()->regenerate();

            return back()->with([
                'type' => 'success',
                'message' => trans('admin.accountSecurity.passwordUpdated'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to update admin password', ['user_id' => $user->id, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }

    public function toggleTwoFactor(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        $validated = $request->validate([
            'two_factor_enabled' => ['required', 'boolean'],
            'current_password' => ['required', 'string', 'current_password:admin'],
        ]);

        try {
            $enabled = (bool) $validated['two_factor_enabled'];

            DB::transaction(static function () use ($user, $enabled): void {
                $user->forceFill([
                    'two_factor_enabled' => $enabled,
                    'updated_by' => $user->id,
                ])->save();
            });

            return back()->with([
                'type' => 'success',
                'message' => $enabled
                    ? trans('admin.accountSecurity.twoFactorEnabledMsg')
                    : trans('admin.accountSecurity.twoFactorDisabledMsg'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to toggle admin 2FA', ['user_id' => $user->id, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }

    public function revokeSession(Request $request, string $sessionId): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        $session = UserSession::query()
            ->where('id', $sessionId)
            ->where('user_id', $user->id)
            ->first();

        if ($session === null) {
            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.notFound'),
            ]);
        }

        if ((string) $session->id === $request->session()->getId()) {
            return back()->with([
                'type' => 'warning',
                'message' => trans('admin.accountSecurity.cannotRevokeCurrentSession'),
            ]);
        }

        try {
            DB::transaction(static function () use ($session): void {
                $session->forceFill([
                    'revoked_at' => now(),
                ])->save();
            });

            return back()->with([
                'type' => 'success',
                'message' => trans('admin.accountSecurity.sessionRevoked'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to revoke admin session', ['session_id' => $sessionId, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }
}
