<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory as TempleNotificationCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNotificationCategoryRepositoryImpl implements TempleNotificationCategoryRepositoryInterface
{
    protected TempleNotificationCategoryQueryHelper $queryHelper;

    public function __construct(
        protected TempleNotificationCategoryModel $model,
        ?TempleNotificationCategoryQueryHelper $queryHelper = null,
    ) {
        $this->queryHelper = $queryHelper ?? new TempleNotificationCategoryQueryHelper;
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        $query = $this->model->newQuery()->with(['parent', 'parent.parent']);

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        /** @var Collection<int, TempleNotificationCategoryModel> $models */
        $models = $query
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return $models
            ->map(fn (TempleNotificationCategoryModel $m): TempleNotificationCategoryEntity => $this->mapToEntity($m))
            ->values()
            ->all();
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getActive(): array
    {
        return $this->getAll(true);
    }

    public function create(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity
    {
        $audit = $entity->getAudit();
        $attributes = [
            'parent_id' => $entity->getParentId(),
            'notification_category_name' => $entity->getNotificationCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $entity->getVersion() ?: 1,
            'is_active' => $entity->getIsActive(),
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ];

        $model = $this->model->newQuery()->create($attributes);
        $model->loadMissing(['parent', 'parent.parent', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNotificationCategoryEntity
    {
        $model = $this->model->newQuery()
            ->with(['parent', 'parent.parent', 'creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity
    {
        $model = $this->model->newQuery()
            ->with(['parent', 'parent.parent', 'creator', 'updater'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'parent_id' => $entity->getParentId(),
            'notification_category_name' => $entity->getNotificationCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
            'version' => $expectedVersion + 1,
            'updated_at' => now(),
        ]);
        $model->save();
        $model->loadMissing(['parent', 'parent.parent', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->newQuery()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory with identifier not found');
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with(['parent', 'parent.parent', 'creator', 'updater']);

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (TempleNotificationCategoryModel $m): TempleNotificationCategoryEntity => $this->mapToEntity($m));
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleNotificationCategoryEntity
    {
        $model = $this->model->newQuery()
            ->with(['parent', 'parent.parent', 'creator', 'updater'])
            ->where('display_order', $displayOrder)
            ->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getAvailableParents(?int $excludeId = null): array
    {
        $query = $this->model->newQuery()
            ->with(['parent', 'parent.parent', 'creator', 'updater'])
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('parent_id')
                    ->orWhereIn(
                        'parent_id',
                        $this->model->newQuery()
                            ->whereNull('parent_id')
                            ->select('id')
                    );
            })
            ->orderByDesc('updated_at');

        if ($excludeId !== null) {
            $excludedIds = [$excludeId];
            $parentIds = [$excludeId];

            while ($parentIds !== []) {
                $childIds = $this->model->newQuery()
                    ->whereIn('parent_id', $parentIds)
                    ->pluck('id')
                    ->all();
                $parentIds = array_values(array_diff($childIds, $excludedIds));
                $excludedIds = array_merge($excludedIds, $parentIds);
            }

            $query->whereNotIn('id', $excludedIds);
        }

        /** @var Collection<int, TempleNotificationCategoryModel> $models */
        $models = $query->get();

        return $models
            ->map(fn (TempleNotificationCategoryModel $model): TempleNotificationCategoryEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    /**
     * @return list<TempleNotificationCategoryEntity>
     */
    public function getChildCategories(int $parentId): array
    {
        /** @var Collection<int, TempleNotificationCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['parent', 'parent.parent'])
            ->where('parent_id', $parentId)
            ->orderBy('display_order')
            ->get();

        return $models
            ->map(fn (TempleNotificationCategoryModel $model): TempleNotificationCategoryEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, title: string}>
     */
    public function getAssociatedCampaigns(int $categoryId): array
    {
        return TempleNotificationCampaign::query()
            ->where('notification_category_id', $categoryId)
            ->orderByDesc('id')
            ->get(['id', 'title'])
            ->map(fn (TempleNotificationCampaign $campaign): array => [
                'id' => (int) $campaign->id,
                'title' => (string) $campaign->title,
            ])
            ->values()
            ->all();
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->newQuery()->max('display_order') ?? 0);
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->newQuery()
            ->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total_count,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 END) as active_count,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 END) as hidden_count,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted_count
            ')
            ->first();

        return [
            'total' => (int) ($row->total_count ?? 0),
            'active' => (int) ($row->active_count ?? 0),
            'hidden' => (int) ($row->hidden_count ?? 0),
            'deleted' => (int) ($row->deleted_count ?? 0),
        ];
    }

    protected function mapToEntity(TempleNotificationCategoryModel $m): TempleNotificationCategoryEntity
    {
        $depthLevel = $m->parent_id === null
            ? 1
            : ($m->parent?->parent_id === null ? 2 : 3);

        return TempleNotificationCategoryEntity::fromPersistence(
            id: (int) $m->id,
            parent_id: $m->parent_id !== null ? (int) $m->parent_id : null,
            notification_category_name: (string) $m->notification_category_name,
            slug: (string) $m->slug,
            description: $m->description !== null ? (string) $m->description : null,
            display_order: (int) $m->display_order,
            version: (int) ($m->version ?? 1),
            is_active: (bool) $m->is_active,
            depth_level: $depthLevel,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_by: $m->created_by !== null ? (int) $m->created_by : null,
            updated_by: $m->updated_by !== null ? (int) $m->updated_by : null,
            created_name: $m->creator?->username ?? ($m->creator?->id ? (string) $m->creator->id : null),
            updated_name: $m->updater?->username ?? ($m->updater?->id ? (string) $m->updater->id : null),
            parent_name: $m->parent?->notification_category_name ?? null,
        );
    }
}
