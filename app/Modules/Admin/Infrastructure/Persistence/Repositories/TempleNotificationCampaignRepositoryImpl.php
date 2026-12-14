<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationCampaign as TempleNotificationCampaignModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleNotificationCampaignRepositoryImpl extends BaseRepository implements TempleNotificationCampaignRepositoryInterface
{
    protected TempleNotificationCampaignModel $model;

    public function __construct(TempleNotificationCampaignModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, TempleNotificationCampaignEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['category', 'template', 'creator', 'updater'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationCampaignModel $model): TempleNotificationCampaignEntity => $this->mapToEntity($model))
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

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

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

    /**
     * @param  array<string, mixed>  $filters
     */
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

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'title', 'channel', 'target_type', 'schedule_type', 'scheduled_at', 'sent_at', 'status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNotificationCampaignModel $model): TempleNotificationCampaignEntity => $this->mapToEntity($model));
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

    private function mapToEntity(TempleNotificationCampaignModel $model): TempleNotificationCampaignEntity
    {
        return new TempleNotificationCampaignEntity(
            id: $model->id,
            notificationCategoryId: $model->notification_category_id,
            templateId: $model->template_id,
            title: $model->title,
            slug: $model->slug,
            description: $model->description,
            channel: $model->channel,
            targetType: $model->target_type,
            segmentFilter: $model->segment_filter,
            recipientCount: $model->recipient_count,
            sentCount: $model->sent_count,
            deliveredCount: $model->delivered_count,
            failedCount: $model->failed_count,
            openedCount: $model->opened_count,
            clickedCount: $model->clicked_count,
            scheduleType: $model->schedule_type,
            scheduledAt: $this->parseCarbon($model->scheduled_at),
            recurrencePattern: $model->recurrence_pattern,
            status: $model->status,
            version: (int) ($model->version ?? 1),
            sentAt: $this->parseCarbon($model->sent_at),
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->name ?? $model->creator?->full_name ?? $model->creator?->username ?? null,
            updatedName: $model->updater?->name ?? $model->updater?->full_name ?? $model->updater?->username ?? null,
            categoryName: $model->category?->notification_category_name ?? null,
            templateTitle: $model->template?->name ?? null
        );
    }
}
