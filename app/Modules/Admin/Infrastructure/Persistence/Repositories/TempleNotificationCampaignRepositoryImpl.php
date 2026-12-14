<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationCampaign as TempleNotificationCampaignModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleNotificationCampaignRepositoryImpl implements TempleNotificationCampaignRepositoryInterface
{
    protected TempleNotificationCampaignModel $model;

    public function __construct(TempleNotificationCampaignModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleNotificationCampaignEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['category', 'template', 'creator', 'updater'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationCampaignModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity
    {
        $model = $this->model->create([
            'notification_category_id' => $entity->getNotificationCategoryId(),
            'template_id' => $entity->getTemplateId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'channel' => $entity->getChannel(),
            'target_type' => $entity->getTargetType(),
            'segment_filter' => $entity->getSegmentFilter(),
            'recipient_count' => $entity->getRecipientCount(),
            'sent_count' => $entity->getSentCount(),
            'delivered_count' => $entity->getDeliveredCount(),
            'failed_count' => $entity->getFailedCount(),
            'opened_count' => $entity->getOpenedCount(),
            'clicked_count' => $entity->getClickedCount(),
            'schedule_type' => $entity->getScheduleType(),
            'scheduled_at' => $entity->getScheduledAtCarbon(),
            'recurrence_pattern' => $entity->getRecurrencePattern(),
            'status' => $entity->getStatus(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNotificationCampaignEntity
    {
        $model = $this->model->query()
            ->with(['category', 'template', 'creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCampaign not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    /**
     * Update an existing campaign with optimistic concurrency locking.
     *
     * @throws NotFoundException
     * @throws ConcurrencyException
     */
    public function update(TempleNotificationCampaignEntity $entity): TempleNotificationCampaignEntity
    {
        $model = $this->model->query()
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCampaign not found with ID: '.$entity->getId());
        }

        $dbVersion = (int) $model->version;
        $expectedVersion = $entity->getVersion();

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'notification_category_id' => $entity->getNotificationCategoryId(),
            'template_id' => $entity->getTemplateId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'channel' => $entity->getChannel(),
            'target_type' => $entity->getTargetType(),
            'segment_filter' => $entity->getSegmentFilter(),
            'schedule_type' => $entity->getScheduleType(),
            'scheduled_at' => $entity->getScheduledAtCarbon(),
            'recurrence_pattern' => $entity->getRecurrencePattern(),
            'status' => $entity->getStatus(),
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $expectedVersion + 1,
        ]);

        $model->save();

        $updatedModel = $this->model->query()->with(['category', 'template', 'creator', 'updater'])->findOrFail($model->id);

        return $this->mapToEntity($updatedModel);
    }

    /**
     * Soft delete a campaign by ID.
     *
     * @throws NotFoundException
     */
    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCampaign with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['category', 'template', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
            $search = '%'.$escapedSearch.'%';
            $query->where(function ($q) use ($search, $rawSearch) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('title', 'like', $search)
                    ->orWhere('slug', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('channel', 'like', $search)
                    ->orWhere('target_type', 'like', $search)
                    ->orWhere('schedule_type', 'like', $search)
                    ->orWhere('status', 'like', $search)
                    ->orWhere('scheduled_at', 'like', $search)
                    ->orWhere('created_at', 'like', $search)
                    ->orWhere('updated_at', 'like', $search)
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                            ->orWhere('notification_category_name', 'like', $search);
                    })
                    ->orWhereHas('template', function ($templateQuery) use ($search) {
                        $templateQuery->where(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                            ->orWhere('name', 'like', $search);
                    })
                    ->orWhereHas('creator', function ($userQuery) use ($search) {
                        $userQuery->where(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                            ->orWhere('username', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search);
                    })
                    ->orWhereHas('updater', function ($userQuery) use ($search) {
                        $userQuery->where(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                            ->orWhere('username', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search);
                    });

                if (is_numeric($rawSearch)) {
                    $count = (int) $rawSearch;
                    $q->orWhere('recipient_count', $count)
                        ->orWhere('sent_count', $count)
                        ->orWhere('failed_count', $count);
                }

                $normalized = Str::lower($rawSearch);
                $ascii = Str::ascii($normalized);
                $statusTerms = [
                    'draft' => ['bản nháp', 'ban nhap', 'draft'],
                    'scheduled' => ['lên lịch', 'len lich', 'scheduled'],
                    'sending' => ['đang gửi', 'dang gui', 'sending'],
                    'completed' => ['hoàn thành', 'hoan thanh', 'completed'],
                    'cancelled' => ['đã hủy', 'da huy', 'cancelled', 'canceled'],
                ];

                foreach ($statusTerms as $status => $terms) {
                    foreach ($terms as $term) {
                        if (str_contains($normalized, $term) || str_contains($ascii, Str::ascii($term))) {
                            $q->orWhere('status', $status);
                            break;
                        }
                    }
                }

                if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                    $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                    $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                    $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                    $date = "{$matches[3]}-{$month}-{$day}{$time}";
                    $q->orWhere('scheduled_at', 'like', '%'.$date.'%')
                        ->orWhere('created_at', 'like', '%'.$date.'%')
                        ->orWhere('updated_at', 'like', '%'.$date.'%');
                }
            });
        }

        if (! empty($filters['notification_category_id'])) {
            $query->where('notification_category_id', $filters['notification_category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'title', 'channel', 'target_type', 'schedule_type', 'scheduled_at', 'sent_at', 'status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNotificationCampaignModel $m) => $this->mapToEntity($m));
    }

    public function getTotalCampaigns(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalDraftData(): int
    {
        return $this->model->query()->where('status', 'draft')->count();
    }

    /**
     * @return array{total: int, draft: int, scheduled: int, completed: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->newQuery()
            ->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total_count,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'draft' THEN 1 END) as draft_count,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'scheduled' THEN 1 END) as scheduled_count,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'completed' THEN 1 END) as completed_count,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted_count
            ")
            ->first();

        return [
            'total' => (int) ($row->total_count ?? 0),
            'draft' => (int) ($row->draft_count ?? 0),
            'scheduled' => (int) ($row->scheduled_count ?? 0),
            'completed' => (int) ($row->completed_count ?? 0),
            'deleted' => (int) ($row->deleted_count ?? 0),
        ];
    }

    private function mapToEntity(TempleNotificationCampaignModel $m): TempleNotificationCampaignEntity
    {
        return new TempleNotificationCampaignEntity(
            id: $m->id,
            notification_category_id: $m->notification_category_id,
            template_id: $m->template_id,
            title: $m->title,
            slug: $m->slug,
            description: $m->description,
            channel: $m->channel,
            target_type: $m->target_type,
            segment_filter: $m->segment_filter,
            recipient_count: $m->recipient_count,
            sent_count: $m->sent_count,
            delivered_count: $m->delivered_count,
            failed_count: $m->failed_count,
            opened_count: $m->opened_count,
            clicked_count: $m->clicked_count,
            schedule_type: $m->schedule_type,
            scheduled_at: $m->scheduled_at ? Carbon::parse($m->scheduled_at) : null,
            recurrence_pattern: $m->recurrence_pattern,
            status: $m->status,
            version: (int) ($m->version ?? 1),
            sent_at: $m->sent_at ? Carbon::parse($m->sent_at) : null,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username ?? null,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username ?? null,
            category_name: $m->category?->notification_category_name ?? null,
            template_title: $m->template?->name ?? null
        );
    }
}
