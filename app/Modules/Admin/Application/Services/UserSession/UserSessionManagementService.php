<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\UserSession;

use App\Helpers\DateTimeHelper;
use App\Models\SecurityLog;
use App\Models\UserSession;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSessionManagementService
{
    public const SORT_MAP = [
        'lastActivity' => 'last_activity',
        'lastActivityAt' => 'last_activity',
        'last_activity' => 'last_activity',
        'device' => 'device',
        'isSuspicious' => 'is_suspicious',
        'is_suspicious' => 'is_suspicious',
        'createdAt' => 'created_at',
        'created_at' => 'created_at',
    ];

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string, per_page: int}  $filters
     */
    public function paginate(array $filters, ?string $statusFilter = null, ?string $currentSessionId = null): LengthAwarePaginator
    {
        $query = UserSession::query()->with(['user:id,username,email']);
        $this->applySearch($query, $filters['search']);
        $this->applyStatusFilter($query, $statusFilter);
        $query->orderBy($filters['sort_by'], $filters['sort_dir'])->orderBy('id');

        return $query->paginate($filters['per_page'])
            ->through(fn (UserSession $item): array => $this->formatRecord($item, $currentSessionId));
    }

    /**
     * @return array{total: int, active: int, suspicious: int}
     */
    public function getStats(): array
    {
        $counts = UserSession::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN revoked_at IS NULL AND is_suspicious = false THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_suspicious = true THEN 1 ELSE 0 END) as suspicious_count')
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'active' => (int) ($counts?->active_count ?? 0),
            'suspicious' => (int) ($counts?->suspicious_count ?? 0),
        ];
    }

    public function findById(string $id): ?UserSession
    {
        return UserSession::query()
            ->with(['user:id,username,email'])
            ->where('id', $id)
            ->first();
    }

    public function revokeSession(UserSession $record, ?int $actorId, ?string $customReason = null): void
    {
        $reason = trim((string) $customReason) !== ''
            ? trim((string) $customReason)
            : 'Revoked as suspicious by administrator';

        DB::transaction(function () use ($record, $actorId, $reason): void {
            $record->forceFill([
                'is_suspicious' => true,
                'suspicious_reason' => $reason,
                'revoked_at' => now(),
            ])->save();

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('id', $record->id)->delete();
            }

            $this->logRevocation(
                $record->user_id !== null ? (int) $record->user_id : null,
                'session_revoked_suspicious',
                $record->ip_address,
                $record->user_agent,
                "Admin ID {$actorId} revoked suspicious session [{$record->id}]: {$reason}",
            );
        });
    }

    public function revokeAllForUser(int $userId, ?int $actorId, ?string $customReason = null): int
    {
        $reason = trim((string) $customReason) !== ''
            ? trim((string) $customReason)
            : 'All user sessions revoked by administrator';

        return DB::transaction(function () use ($userId, $actorId, $reason): int {
            $affected = UserSession::query()
                ->where('user_id', $userId)
                ->whereNull('revoked_at')
                ->update([
                    'is_suspicious' => true,
                    'suspicious_reason' => $reason,
                    'revoked_at' => now(),
                ]);

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $userId)->delete();
            }

            $this->logRevocation(
                $userId,
                'user_all_sessions_revoked',
                null,
                null,
                "Admin ID {$actorId} revoked all {$affected} active session(s) for user ID {$userId}: {$reason}",
            );

            return $affected;
        });
    }

    public function deleteSession(UserSession $record): void
    {
        DB::transaction(static function () use ($record): void {
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('id', $record->id)->delete();
            }
            $record->delete();
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(UserSession $record, ?string $currentSessionId = null): array
    {
        $isExpired = $record->expires_at !== null && $record->expires_at->isPast();
        $isActive = $record->revoked_at === null && ! $record->is_suspicious && ! $isExpired;

        return [
            'id' => (string) $record->id,
            'user_id' => $record->user_id !== null ? (int) $record->user_id : null,
            'username' => $record->user?->username,
            'email' => $record->user?->email,
            'ip_address' => $record->ip_address,
            'user_agent' => $record->user_agent,
            'device' => $record->device,
            'is_suspicious' => (bool) $record->is_suspicious,
            'suspicious_reason' => $record->suspicious_reason,
            'last_activity_at' => $record->last_activity
                ? DateTimeHelper::formatNullableDateTime(date('Y-m-d H:i:s', (int) $record->last_activity))
                : null,
            'expires_at' => DateTimeHelper::formatNullableDateTime($record->expires_at),
            'revoked_at' => DateTimeHelper::formatNullableDateTime($record->revoked_at),
            'is_active' => $isActive,
            'is_current' => $currentSessionId !== null && $currentSessionId === (string) $record->id,
            'created_at' => DateTimeHelper::formatNullableDateTime($record->created_at),
            'urls' => [
                'show' => route('admin.user-sessions.show', ['id' => $record->id]),
                'revoke' => route('admin.user-sessions.revoke', ['id' => $record->id]),
                'revokeAll' => $record->user_id !== null
                    ? route('admin.user-sessions.revokeAllForUser', ['userId' => $record->user_id])
                    : null,
                'delete' => route('admin.user-sessions.destroy', ['id' => $record->id]),
            ],
        ];
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        $keyword = trim((string) $search);
        if ($keyword === '') {
            return;
        }

        $like = '%'.addcslashes(mb_strtolower($keyword), '\\%_').'%';
        $query->where(static function (Builder $nested) use ($like): void {
            $nested->whereRaw("LOWER(COALESCE(ip_address, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(device, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(suspicious_reason, '')) LIKE ?", [$like])
                ->orWhereHas('user', static fn (Builder $u) => $u
                    ->whereRaw('LOWER(username) LIKE ? OR LOWER(email) LIKE ?', [$like, $like]));
        });
    }

    private function applyStatusFilter(Builder $query, ?string $statusFilter): void
    {
        if ($statusFilter === 'active') {
            $query->whereNull('revoked_at')->where('is_suspicious', false);
        } elseif ($statusFilter === 'suspicious') {
            $query->where('is_suspicious', true);
        } elseif ($statusFilter === 'revoked') {
            $query->whereNotNull('revoked_at');
        }
    }

    private function logRevocation(?int $userId, string $eventType, ?string $ip, ?string $ua, string $description): void
    {
        if ($userId === null || ! Schema::hasTable('security_logs')) {
            return;
        }

        SecurityLog::query()->create([
            'user_id' => $userId,
            'event_type' => $eventType,
            'severity' => 'high',
            'ip_address' => $ip,
            'user_agent' => $ua,
            'description' => $description,
        ]);
    }
}
