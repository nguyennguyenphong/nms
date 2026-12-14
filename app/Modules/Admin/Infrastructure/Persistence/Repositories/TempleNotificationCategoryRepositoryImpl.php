<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory as TempleNotificationCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNotificationCategoryRepositoryImpl extends BaseRepository implements TempleNotificationCategoryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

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
            ->map(fn (TempleNotificationCategoryModel $model): TempleNotificationCategoryEntity => $this->mapToEntity($model))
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

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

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
        $model->load(['parent', 'parent.parent', 'creator', 'updater']);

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

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNotificationCategoryModel $model): TempleNotificationCategoryEntity => $this->mapToEntity($model));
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

    protected function mapToEntity(TempleNotificationCategoryModel $model): TempleNotificationCategoryEntity
    {
        $depthLevel = $model->parent_id === null
            ? 1
            : ($model->parent?->parent_id === null ? 2 : 3);

        return TempleNotificationCategoryEntity::reconstitute([
            'id' => (int) $model->id,
            'parent_id' => $this->parseNullableInt($model->parent_id),
            'notification_category_name' => (string) $model->notification_category_name,
            'slug' => (string) $model->slug,
            'description' => $model->description !== null ? (string) $model->description : null,
            'display_order' => (int) $model->display_order,
            'version' => (int) ($model->version ?? 1),
            'is_active' => (bool) $model->is_active,
            'depth_level' => $depthLevel,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'deleted_at' => $model->deleted_at,
            'created_by' => $this->parseNullableInt($model->created_by),
            'updated_by' => $this->parseNullableInt($model->updated_by),
            'created_name' => $model->creator?->username ?? ($model->creator?->id ? (string) $model->creator->id : null),
            'updated_name' => $model->updater?->username ?? ($model->updater?->id ? (string) $model->updater->id : null),
            'parent_name' => $model->parent?->notification_category_name ?? null,
        ]);
    }
}
