<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Announcement;

use App\Helpers\DateTimeHelper;
use App\Models\TempleWebAnnouncement;
use App\Models\TempleWebAnnouncementRecipient;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserAnnouncementService
{
    private const CACHE_TTL_SECONDS = 60;

    private const CHUNK_SIZE = 500;

    public function dispatchToEligibleUsers(TempleWebAnnouncement $announcement): int
    {
        if ($announcement->status !== 'published') {
            return 0;
        }

        $now = now();
        $channel = $announcement->display_channel ?: 'inbox';
        $inserted = 0;
        $eligibleIds = [];

        $this->buildTargetUsersQuery($announcement)
            ->select(['users.id'])
            ->orderBy('users.id')
            ->chunkById(self::CHUNK_SIZE, function (Collection $users) use ($announcement, $channel, $now, &$inserted, &$eligibleIds): void {
                $batchIds = $users->pluck('id')->all();
                array_push($eligibleIds, ...$batchIds);

                $rows = $users->map(static fn (User $user): array => [
                    'announcement_id' => $announcement->id,
                    'user_id' => $user->id,
                    'delivery_channel' => $channel,
                    'delivered_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                if ($rows !== []) {
                    $inserted += DB::table('temple_web_announcement_recipients')->insertOrIgnore($rows);
                    foreach ($batchIds as $userId) {
                        $this->forgetUserCaches((int) $userId);
                    }
                }
            });

        $this->pruneIneligibleRecipients($announcement->id, $eligibleIds);
        $announcement->forceFill(['dispatched_at' => $now])->saveQuietly();
        Cache::forget('public_web_announcements_feed');

        return $inserted;
    }

    /**
     * @param  list<int>  $eligibleIds
     */
    private function pruneIneligibleRecipients(int $announcementId, array $eligibleIds): void
    {
        $staleQuery = TempleWebAnnouncementRecipient::query()
            ->where('announcement_id', $announcementId);

        if ($eligibleIds !== []) {
            $staleQuery->whereNotIn('user_id', $eligibleIds);
        }

        $staleUserIds = $staleQuery->pluck('user_id')->all();
        if ($staleUserIds === []) {
            return;
        }

        TempleWebAnnouncementRecipient::query()
            ->where('announcement_id', $announcementId)
            ->whereIn('user_id', $staleUserIds)
            ->delete();

        foreach ($staleUserIds as $staleUserId) {
            $this->forgetUserCaches((int) $staleUserId);
        }
    }

    public function syncMissingInboxForUser(User $user): void
    {
        $syncKey = "user_announcements_sync:{$user->id}";
        if (Cache::has($syncKey)) {
            return;
        }

        Cache::put($syncKey, true, self::CACHE_TTL_SECONDS);

        $now = now();
        $existingIds = TempleWebAnnouncementRecipient::query()
            ->where('user_id', $user->id)
            ->pluck('announcement_id');

        $pending = TempleWebAnnouncement::query()
            ->currentlyPublished()
            ->where('auto_dispatch', true)
            ->where('audience_type', 'all')
            ->when($existingIds->isNotEmpty(), static fn (Builder $q) => $q->whereNotIn('id', $existingIds))
            ->get(['id', 'display_channel']);

        if ($pending->isEmpty()) {
            return;
        }

        $rows = $pending->map(static fn (TempleWebAnnouncement $item): array => [
            'announcement_id' => $item->id,
            'user_id' => $user->id,
            'delivery_channel' => $item->display_channel ?: 'inbox',
            'delivered_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        DB::table('temple_web_announcement_recipients')->insertOrIgnore($rows);
        $this->forgetUserCaches($user->id);
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int, unread_count: int}}
     */
    public function getUserInbox(User $user, int $perPage = 15, bool $unreadOnly = false): array
    {
        $this->syncMissingInboxForUser($user);
        $perPage = max(1, min(50, $perPage));

        $query = TempleWebAnnouncementRecipient::query()
            ->with(['announcement'])
            ->where('user_id', $user->id)
            ->whereNull('dismissed_at')
            ->whereHas('announcement', static fn (Builder $q) => $q->currentlyPublished())
            ->when($unreadOnly, static fn (Builder $q) => $q->whereNull('read_at'))
            ->orderByDesc('delivered_at')
            ->orderByDesc('id');

        $paginator = $query->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(fn (TempleWebAnnouncementRecipient $recipient): array => $this->formatRecipientItem($recipient))
            ->values()
            ->all();

        return [
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'unread_count' => $this->getUnreadCount($user),
            ],
        ];
    }

    public function getUnreadCount(User $user): int
    {
        $this->syncMissingInboxForUser($user);

        return (int) Cache::remember(
            "user_announcements_unread:{$user->id}",
            30,
            static fn (): int => TempleWebAnnouncementRecipient::query()
                ->where('user_id', $user->id)
                ->whereNull('read_at')
                ->whereNull('dismissed_at')
                ->whereHas('announcement', static fn (Builder $q) => $q->currentlyPublished())
                ->count()
        );
    }

    public function markAsRead(User $user, int $announcementId): bool
    {
        $updated = TempleWebAnnouncementRecipient::query()
            ->where('user_id', $user->id)
            ->where('announcement_id', $announcementId)
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        $this->forgetUserCaches($user->id);

        return $updated > 0;
    }

    public function markAllAsRead(User $user): int
    {
        $updated = TempleWebAnnouncementRecipient::query()
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->whereNull('dismissed_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        $this->forgetUserCaches($user->id);

        return $updated;
    }

    public function dismiss(User $user, int $announcementId): bool
    {
        $now = now();
        TempleWebAnnouncementRecipient::query()
            ->where('user_id', $user->id)
            ->where('announcement_id', $announcementId)
            ->whereNull('read_at')
            ->update(['read_at' => $now, 'updated_at' => $now]);

        $updated = TempleWebAnnouncementRecipient::query()
            ->where('user_id', $user->id)
            ->where('announcement_id', $announcementId)
            ->whereNull('dismissed_at')
            ->update([
                'dismissed_at' => $now,
                'updated_at' => $now,
            ]);

        $this->forgetUserCaches($user->id);

        return $updated > 0;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublicAnnouncements(int $limit = 10): array
    {
        $limit = max(1, min(30, $limit));

        return Cache::remember(
            'public_web_announcements_feed',
            self::CACHE_TTL_SECONDS,
            static fn (): array => TempleWebAnnouncement::query()
                ->currentlyPublished()
                ->where('audience_type', 'all')
                ->whereIn('display_channel', ['all', 'web_banner', 'mobile_push'])
                ->orderByDesc('is_pinned')
                ->orderByDesc('publish_start')
                ->orderByDesc('id')
                ->limit($limit)
                ->get()
                ->map(static fn (TempleWebAnnouncement $item): array => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'summary' => $item->summary,
                    'content' => $item->content,
                    'announcement_type' => $item->announcement_type,
                    'display_channel' => $item->display_channel,
                    'priority' => $item->priority,
                    'is_pinned' => (bool) $item->is_pinned,
                    'action_url' => $item->action_url,
                    'deep_link' => $item->deep_link,
                    'payload' => $item->payload,
                    'publish_start' => DateTimeHelper::formatDateTime($item->publish_start),
                    'publish_end' => DateTimeHelper::formatDateTime($item->publish_end),
                ])
                ->all()
        );
    }

    /**
     * @return Builder<User>
     */
    private function buildTargetUsersQuery(TempleWebAnnouncement $announcement): Builder
    {
        $query = User::query()->where('is_active', true);
        $audience = $announcement->audience_type ?: 'all';

        if ($audience === 'users') {
            $userIds = array_values(array_filter(array_map('intval', (array) ($announcement->target_user_ids ?? []))));

            return $query->whereIn('id', $userIds !== [] ? $userIds : [0]);
        }

        if ($audience === 'roles') {
            $roleIds = array_values(array_filter(array_map('intval', (array) ($announcement->target_role_ids ?? []))));

            return $query->whereHas('roles', static function (Builder $q) use ($roleIds): void {
                $q->whereIn('role.id', $roleIds !== [] ? $roleIds : [0])
                    ->where('role_user.is_active', true);
            });
        }

        if ($audience === 'admins') {
            return $query->whereHas('roles', static fn (Builder $q) => $q->where('role_user.is_active', true));
        }

        if ($audience === 'members') {
            return $query->whereDoesntHave('roles', static fn (Builder $q) => $q->where('role_user.is_active', true));
        }

        return $query;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatRecipientItem(TempleWebAnnouncementRecipient $recipient): array
    {
        $item = $recipient->announcement;

        return [
            'id' => $item?->id,
            'recipient_id' => $recipient->id,
            'title' => $item?->title,
            'slug' => $item?->slug,
            'summary' => $item?->summary,
            'content' => $item?->content,
            'announcement_type' => $item?->announcement_type,
            'display_channel' => $recipient->delivery_channel,
            'priority' => $item?->priority,
            'is_pinned' => (bool) ($item?->is_pinned ?? false),
            'action_url' => $item?->action_url,
            'deep_link' => $item?->deep_link,
            'payload' => $item?->payload,
            'is_read' => $recipient->read_at !== null,
            'read_at' => DateTimeHelper::formatDateTime($recipient->read_at),
            'delivered_at' => DateTimeHelper::formatDateTime($recipient->delivered_at),
            'publish_start' => DateTimeHelper::formatDateTime($item?->publish_start),
        ];
    }

    private function forgetUserCaches(int $userId): void
    {
        Cache::forget("user_announcements_unread:{$userId}");
    }
}
