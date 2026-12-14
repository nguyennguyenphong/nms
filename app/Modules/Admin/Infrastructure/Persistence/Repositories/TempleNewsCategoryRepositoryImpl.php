<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNewsCategory as TempleNewsCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNewsCategoryRepositoryImpl extends BaseRepository implements TempleNewsCategoryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    public function __construct(
        protected TempleNewsCategoryModel $model,
        private readonly TempleNewsCategoryQueryHelper $queryHelper = new TempleNewsCategoryQueryHelper,
    ) {}

    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleNewsCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return $models
            ->map(fn (TempleNewsCategoryModel $model): TempleNewsCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getActive(): array
    {
        /** @var Collection<int, TempleNewsCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleNewsCategoryModel $model): TempleNewsCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity
    {
        $audit = $entity->getAudit();
        $attributes = [
            'slug' => $entity->getSlug(),
            'news_category_name' => $entity->getNewsCategoryName(),
            'description' => $entity->getDescription(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $entity->getVersion(),
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ];

        if ($entity->getId() > 0) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->loadMissing(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNewsCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNewsCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity
    {
        /** @var TempleNewsCategoryModel|null $model */
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNewsCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $model->fill([
            'news_category_name' => $entity->getNewsCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNewsCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $this->queryHelper->applySearchFilter($query, (string) $filters['search']);
        }

        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNewsCategoryModel $model): TempleNewsCategoryEntity => $this->mapToEntity($model));
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleNewsCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('display_order', $displayOrder)
            ->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getTotalTempleNewsCategory(): int
    {
        return $this->model->query()->count();
    }

    public function getActiveTempleNewsCategory(): int
    {
        return $this->countByActiveStatus(true);
    }

    public function getInActiveTempleNewsCategory(): int
    {
        return $this->countByActiveStatus(false);
    }

    public function getHiddenTempleNewsCategory(): int
    {
        return $this->countByActiveStatus(false);
    }

    private function mapToEntity(TempleNewsCategoryModel $model): TempleNewsCategoryEntity
    {
        return TempleNewsCategoryEntity::reconstitute([
            'id' => (int) $model->id,
            'slug' => $model->slug,
            'news_category_name' => (string) $model->news_category_name,
            'description' => $model->description,
            'is_active' => (bool) $model->is_active,
            'display_order' => (int) $model->display_order,
            'version' => (int) ($model->version ?? 1),
            'deleted_at' => $this->parseCarbon($model->deleted_at),
            'created_at' => $this->parseCarbon($model->created_at),
            'updated_at' => $this->parseCarbon($model->updated_at),
            'created_by' => $this->parseNullableInt($model->created_by),
            'updated_by' => $this->parseNullableInt($model->updated_by),
        ]);
    }
}
