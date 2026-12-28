<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Account;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AccountSecurityService
{
    /**
     * Build props for the admin account security page.
     *
     * @return array{
     *     account: array<string, mixed>,
     *     sessions: array<int, array<string, mixed>>,
     *     urls: array<string, string>
     * }
     */
    public function getSecurityPayload(User $user, string $currentSessionId): array
    {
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

        return [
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
                'revokeAllSessions' => route('admin.account.security.sessions.revoke-all'),
            ],
        ];
    }

    public function isSameAsCurrentPassword(User $user, string $newPassword): bool
    {
        return Hash::check($newPassword, (string) $user->password);
    }

    public function updatePassword(User $user, string $newPassword): void
    {
        DB::transaction(static function () use ($user, $newPassword): void {
            $user->forceFill([
                'password' => Hash::make($newPassword),
                'updated_by' => $user->id,
            ])->save();
        });
    }

    public function toggleTwoFactor(User $user, bool $enabled): bool
    {
        if ((bool) $user->two_factor_enabled === $enabled) {
            return false;
        }

        DB::transaction(static function () use ($user, $enabled): void {
            $user->forceFill([
                'two_factor_enabled' => $enabled,
                'updated_by' => $user->id,
            ])->save();
        });

        return true;
    }

    public function findOwnedSession(User $user, string $sessionId): ?UserSession
    {
        return UserSession::query()
            ->where('id', $sessionId)
            ->where('user_id', $user->id)
            ->first();
    }

    public function revokeSession(UserSession $session): void
    {
        DB::transaction(static function () use ($session): void {
            $session->forceFill([
                'revoked_at' => now(),
            ])->save();

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')
                    ->where('id', (string) $session->id)
                    ->where('user_id', $session->user_id)
                    ->delete();
            }
        });
    }

    public function revokeAllSessions(User $user): int
    {
        return DB::transaction(static function () use ($user): int {
            $revoked = 0;

            if (Schema::hasTable('user_sessions')) {
                $revoked = UserSession::query()
                    ->where('user_id', $user->id)
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => now()]);
            }

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->delete();
            }

            return $revoked;
        });
    }
}
