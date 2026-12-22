<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleWebAnnouncement;

use App\Helpers\DateTimeHelper;
use App\Models\Role;
use App\Models\TempleWebAnnouncement;
use App\Models\User;
use App\Modules\Admin\Application\Jobs\DispatchTempleWebAnnouncementJob;
use App\Modules\Admin\Presentation\Http\Requests\TempleWebAnnouncements\TempleWebAnnouncementRequest;
use App\Modules\Common\Application\Services\Announcement\UserAnnouncementService;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TempleWebAnnouncementManagementService
{
    public function __construct(
        private readonly UserAnnouncementService $userAnnouncementService,
        private readonly TempleWebAnnouncementMediaHelper $mediaHelper,
        private readonly HtmlContentSanitizer $htmlSanitizer,
    ) {}

    /**
     * @param  array{search: string, sort_by: string, sort_dir: string, per_page: int, status?: string, audience_type?: string, announcement_type?: string}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = TempleWebAnnouncement::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount([
                'recipients',
                'recipients as read_recipients_count' => static fn (Builder $q) => $q->whereNotNull('read_at'),
            ]);

        if ($filters['search'] !== '') {
            $term = '%'.$filters['search'].'%';
            $query->where(static function (Builder $q) use ($term): void {
                $q->where('title', 'like', $term)
                    ->orWhere('slug', 'like', $term)
                    ->orWhere('summary', 'like', $term);
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['audience_type'])) {
            $query->where('audience_type', $filters['audience_type']);
        }

        if (! empty($filters['announcement_type'])) {
            $query->where('announcement_type', $filters['announcement_type']);
        }

        return $query->orderBy($filters['sort_by'], $filters['sort_dir'])
            ->paginate($filters['per_page'])
            ->through(fn (TempleWebAnnouncement $item): array => $this->formatRecord($item));
    }

    /**
     * @return array{total: int, published: int, pinned: int, dispatched: int}
     */
    public function getStats(): array
    {
        $counts = TempleWebAnnouncement::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_count, SUM(CASE WHEN is_pinned = true THEN 1 ELSE 0 END) as pinned_count, SUM(CASE WHEN dispatched_at IS NOT NULL THEN 1 ELSE 0 END) as dispatched_count")
            ->first();

        return [
            'total' => (int) ($counts?->total ?? 0),
            'published' => (int) ($counts?->published_count ?? 0),
            'pinned' => (int) ($counts?->pinned_count ?? 0),
            'dispatched' => (int) ($counts?->dispatched_count ?? 0),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getFormOptions(?TempleWebAnnouncement $record = null): array
    {
        $selectedRoleIds = array_values(array_filter(array_map('intval', (array) ($record?->target_role_ids ?? []))));
        $selectedUserIds = array_values(array_filter(array_map('intval', (array) ($record?->target_user_ids ?? []))));

        return [
            'announcementTypeOptions' => $this->mapTranslatedOptions(TempleWebAnnouncementRequest::VALID_TYPES, 'announcementTypes'),
            'displayChannelOptions' => $this->mapTranslatedOptions(TempleWebAnnouncementRequest::VALID_CHANNELS, 'displayChannels'),
            'audienceTypeOptions' => $this->mapTranslatedOptions(TempleWebAnnouncementRequest::VALID_AUDIENCES, 'audienceTypes'),
            'priorityOptions' => $this->mapTranslatedOptions(TempleWebAnnouncementRequest::VALID_PRIORITIES, 'priorities'),
            'statusOptions' => $this->mapTranslatedOptions(TempleWebAnnouncementRequest::VALID_STATUSES, 'statuses'),
            'roleOptions' => $selectedRoleIds !== [] ? $this->searchAudienceOptions('roles', '', $selectedRoleIds) : [],
            'userOptions' => $selectedUserIds !== [] ? $this->searchAudienceOptions('users', '', $selectedUserIds) : [],
        ];
    }

    /**
     * @param  list<int>  $selectedIds
     * @return list<array{value: string, label: string}>
     */
    public function searchAudienceOptions(string $type, string $search = '', array $selectedIds = []): array
    {
        $raw = mb_substr(trim($search), 0, 100);
        $sanitized = str_replace('%', '', $raw);
        $likePattern = "%{$sanitized}%";

        if ($type === 'roles') {
            return Role::query()
                ->where('is_active', true)
                ->when($selectedIds !== [] && $raw === '', static fn (Builder $q) => $q->whereIn('id', $selectedIds))
                ->when($raw !== '', static function (Builder $q) use ($likePattern): void {
                    $q->where(static function (Builder $sub) use ($likePattern): void {
                        $sub->where('role_name', 'like', $likePattern)
                            ->orWhere('description', 'like', $likePattern);
                    });
                })
                ->orderBy('role_name')
                ->limit(50)
                ->get(['id', 'role_name', 'description'])
                ->map(static fn (Role $role): array => [
                    'value' => (string) $role->id,
                    'label' => $role->description ? "{$role->role_name} ({$role->description})" : $role->role_name,
                ])
                ->all();
        }

        return User::query()
            ->where('is_active', true)
            ->when($selectedIds !== [] && $raw === '', static fn (Builder $q) => $q->whereIn('id', $selectedIds))
            ->when($raw !== '', static function (Builder $q) use ($likePattern): void {
                $q->where(static function (Builder $sub) use ($likePattern): void {
                    $sub->where('username', 'like', $likePattern)
                        ->orWhere('email', 'like', $likePattern);
                });
            })
            ->orderBy('username')
            ->limit(50)
            ->get(['id', 'username', 'email'])
            ->map(static fn (User $user): array => [
                'value' => (string) $user->id,
                'label' => "{$user->username} ({$user->email})",
            ])
            ->all();
    }

    public function findById(int $id): ?TempleWebAnnouncement
    {
        return TempleWebAnnouncement::query()
            ->with(['creator:id,username', 'updater:id,username'])
            ->withCount([
                'recipients',
                'recipients as read_recipients_count' => static fn (Builder $q) => $q->whereNotNull('read_at'),
            ])
            ->whereKey($id)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $adminId): TempleWebAnnouncement
    {
        if (isset($data['content']) && is_string($data['content'])) {
            $data['content'] = $this->htmlSanitizer->sanitize($data['content'], 'full');
        }

        $record = DB::transaction(static function () use ($data, $adminId): TempleWebAnnouncement {
            $trashed = TempleWebAnnouncement::withTrashed()
                ->where('slug', $data['slug'])
                ->whereNotNull('deleted_at')
                ->first();

            $model = $trashed ?? new TempleWebAnnouncement;
            if ($trashed !== null) {
                $trashed->restore();
            } else {
                $model->created_by = $adminId;
            }

            $model->fill($data);
            $model->updated_by = $adminId;
            $model->save();

            return $model;
        });

        $this->mediaHelper->dispatchSync(
            modelId: $record->id,
            thumbnail: null,
            banner: null,
            content: (string) $record->content,
            actorId: $adminId,
            title: (string) $record->title,
        );

        if ($record->status === 'published' && $record->auto_dispatch) {
            DispatchTempleWebAnnouncementJob::dispatch($record->id);
        }

        return $record;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(TempleWebAnnouncement $record, array $data, ?int $adminId): bool
    {
        if (isset($data['content']) && is_string($data['content'])) {
            $data['content'] = $this->htmlSanitizer->sanitize($data['content'], 'full');
        }

        $record->fill($data);
        if (! $record->isDirty()) {
            return false;
        }

        $shouldDispatch = $record->status === 'published'
            && $record->auto_dispatch
            && ($record->dispatched_at === null || $record->isDirty(['audience_type', 'target_role_ids', 'target_user_ids', 'status']));

        DB::transaction(static function () use ($record, $adminId): void {
            $record->updated_by = $adminId;
            $record->save();
        });

        Cache::forget('public_web_announcements_feed');

        $this->mediaHelper->dispatchSync(
            modelId: $record->id,
            thumbnail: null,
            banner: null,
            content: (string) $record->content,
            actorId: $adminId,
            title: (string) $record->title,
        );

        if ($shouldDispatch) {
            DispatchTempleWebAnnouncementJob::dispatch($record->id);
        }

        return true;
    }

    public function delete(TempleWebAnnouncement $record, ?int $adminId): void
    {
        DB::transaction(static function () use ($record, $adminId): void {
            $record->forceFill(['updated_by' => $adminId])->save();
            $record->delete();
        });

        Cache::forget('public_web_announcements_feed');

        $this->mediaHelper->dispatchSync(
            modelId: $record->id,
            thumbnail: null,
            banner: null,
            content: '',
            actorId: $adminId,
            title: (string) $record->title,
        );
    }

    public function dispatchNow(TempleWebAnnouncement $record): void
    {
        DispatchTempleWebAnnouncementJob::dispatch($record->id);
    }

    /**
     * @return array<string, mixed>
     */
    public function formatRecord(TempleWebAnnouncement $record): array
    {
        return [
            'id' => $record->id,
            'title' => $record->title,
            'slug' => $record->slug,
            'summary' => $record->summary,
            'content' => $record->content,
            'announcement_type' => $record->announcement_type ?? 'general',
            'display_channel' => $record->display_channel ?? 'all',
            'audience_type' => $record->audience_type ?? 'all',
            'target_role_ids' => array_map('strval', (array) ($record->target_role_ids ?? [])),
            'target_user_ids' => array_map('strval', (array) ($record->target_user_ids ?? [])),
            'action_url' => $record->action_url,
            'deep_link' => $record->deep_link,
            'payload' => $record->payload ? json_encode($record->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '',
            'priority' => $record->priority,
            'is_pinned' => (bool) $record->is_pinned,
            'auto_dispatch' => (bool) ($record->auto_dispatch ?? true),
            'dispatched_at' => DateTimeHelper::formatDateTime($record->dispatched_at),
            'recipients_count' => (int) ($record->recipients_count ?? 0),
            'read_recipients_count' => (int) ($record->read_recipients_count ?? 0),
            'view_count' => (int) $record->view_count,
            'status' => $record->status,
            'publish_start' => DateTimeHelper::formatDateTime($record->publish_start),
            'publish_end' => DateTimeHelper::formatDateTime($record->publish_end),
            'publish_start_input' => $record->publish_start?->format('Y-m-d\TH:i') ?? '',
            'publish_end_input' => $record->publish_end?->format('Y-m-d\TH:i') ?? '',
            'created_by' => $record->creator?->username,
            'updated_by' => $record->updater?->username,
            'created_at' => DateTimeHelper::formatDateTime($record->created_at),
            'updated_at' => DateTimeHelper::formatDateTime($record->updated_at),
            'urls' => [
                'show' => route('admin.temple-web-announcements.show', ['id' => $record->id]),
                'delete' => route('admin.temple-web-announcements.confirmDelete', ['id' => $record->id]),
                'dispatch' => route('admin.temple-web-announcements.dispatch', ['id' => $record->id]),
            ],
        ];
    }

    /**
     * @param  array<int, string>  $values
     * @return list<array{value: string, label: string}>
     */
    private function mapTranslatedOptions(array $values, string $group): array
    {
        return array_map(
            static fn (string $value): array => [
                'value' => $value,
                'label' => trans("admin.templeWebAnnouncements.{$group}.{$value}"),
            ],
            $values
        );
    }
}
