<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\UserSession;

use App\Models\SecurityLog;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSessionGuardService
{
    /**
     * Validate and record the current admin session; return false if expired, suspicious, or revoked.
     */
    public function validateAndTrack(Request $request, User $user): bool
    {
        try {
            $sessionId = Schema::hasTable('user_sessions') ? $request->session()->getId() : '';
            $isValid = true;

            if ($sessionId !== '') {
                $existing = UserSession::query()->where('id', $sessionId)->first();
                $currentIp = $request->ip();
                $currentUa = (string) $request->userAgent();

                if ($existing !== null && $this->isRevokedOrExpired($existing)) {
                    $isValid = false;
                } elseif ($existing !== null && $this->isHijackSuspected($existing, $currentIp, $currentUa)) {
                    $this->markSuspiciousAndRevoke($existing, $user, $sessionId, $currentIp, $currentUa);
                    $isValid = false;
                } else {
                    $this->upsertSession($sessionId, $user, $currentIp, $currentUa);
                }
            }

            return $isValid;
        } catch (\Throwable) {
            return true;
        }
    }

    private function isRevokedOrExpired(UserSession $existing): bool
    {
        if ($existing->revoked_at !== null || (bool) $existing->is_suspicious) {
            return true;
        }

        return $existing->expires_at !== null && $existing->expires_at->isPast();
    }

    private function markSuspiciousAndRevoke(
        UserSession $existing,
        User $user,
        string $sessionId,
        ?string $ip,
        string $userAgent,
    ): void {
        $existing->forceFill([
            'is_suspicious' => true,
            'suspicious_reason' => 'IP or User-Agent mismatch detected',
            'revoked_at' => now(),
        ])->save();

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('id', $sessionId)->delete();
        }

        $this->logSuspiciousSession($user, $sessionId, $ip, $userAgent);
    }

    private function isHijackSuspected(UserSession $existing, ?string $currentIp, string $currentUa): bool
    {
        $ipChanged = $existing->ip_address !== null
            && $currentIp !== null
            && $existing->ip_address !== $currentIp;

        $uaChanged = $existing->user_agent !== null
            && $existing->user_agent !== ''
            && $currentUa !== ''
            && $existing->user_agent !== $currentUa;

        return $ipChanged || $uaChanged;
    }

    private function upsertSession(string $sessionId, User $user, ?string $ip, string $userAgent): void
    {
        $lifetimeMinutes = (int) config('session.lifetime', 120);

        UserSession::withoutEvents(function () use ($sessionId, $user, $ip, $userAgent, $lifetimeMinutes): void {
            UserSession::query()->updateOrCreate(
                ['id' => $sessionId],
                [
                    'user_id' => $user->id,
                    'ip_address' => $ip,
                    'user_agent' => $userAgent !== '' ? $userAgent : null,
                    'payload' => '',
                    'last_activity' => time(),
                    'device' => $this->detectDevice($userAgent),
                    'is_suspicious' => false,
                    'expires_at' => now()->addMinutes($lifetimeMinutes),
                ]
            );
        });
    }

    private function detectDevice(string $userAgent): string
    {
        $lower = strtolower($userAgent);
        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            return 'mobile';
        }
        if (str_contains($lower, 'ipad') || str_contains($lower, 'tablet')) {
            return 'tablet';
        }

        return $lower !== '' ? 'desktop' : 'other';
    }

    private function logSuspiciousSession(User $user, string $sessionId, ?string $ip, string $userAgent): void
    {
        try {
            if (! Schema::hasTable('security_logs')) {
                return;
            }

            SecurityLog::query()->create([
                'user_id' => $user->id,
                'event_type' => 'session_suspicious_logout',
                'severity' => 'high',
                'ip_address' => $ip,
                'user_agent' => $userAgent !== '' ? $userAgent : null,
                'description' => "Suspicious session [{$sessionId}] automatically revoked and logged out.",
            ]);
        } catch (\Throwable) {
            // Never block logout flow if security_logs insert fails
        }
    }
}
