<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleEventCategory as TempleEventCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleEventCategoryRepositoryImpl implements TempleEventCategoryRepositoryInterface
{
    private const CONCURRENCY_MESSAGE = 'Data has been updated by another session. Please reload and try again.';

    public function __construct(
        protected TempleEventCategoryModel $model,
        private readonly TempleEventCategoryQueryHelper $queryHelper = new TempleEventCategoryQueryHelper,
    ) {}

    /**
     * @return array<int, TempleEventCategoryEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleEventCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return $models
            ->map(fn (TempleEventCategoryModel $model): TempleEventCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    /**
     * @return array<int, TempleEventCategoryEntity>
     */
    public function getActive(): array
    {
        /** @var Collection<int, TempleEventCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleEventCategoryModel $model): TempleEventCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleEventCategoryEntity $entity): TempleEventCategoryEntity
    {
        $audit = $entity->getAudit();
        $attributes = [
            'slug' => $entity->getSlug(),
            'event_category_name' => $entity->getEventCategoryName(),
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

    public function findById(int $id): TempleEventCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleEventCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleEventCategoryEntity $entity): TempleEventCategoryEntity
    {
        /** @var TempleEventCategoryModel|null $model */
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleEventCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(self::CONCURRENCY_MESSAGE);
        }

        $model->fill([
            'event_category_name' => $entity->getEventCategoryName(),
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
            throw new NotFoundException('TempleEventCategory with identifier not found: '.$id);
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

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleEventCategoryModel $m): TempleEventCategoryEntity => $this->mapToEntity($m));
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleEventCategoryEntity
    {
        $m = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('display_order', $displayOrder)
            ->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
    }

    public function getTotalTempleEventCategory(): int
    {
        return $this->model->query()->count();
    }

    public function getActiveTempleEventCategory(): int
    {
        return $this->countByActiveStatus(true);
    }

    public function getInActiveTempleEventCategory(): int
    {
        return $this->countByActiveStatus(false);
    }

    public function getHiddenTempleEventCategory(): int
    {
        return $this->countByActiveStatus(false);
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->query()->onlyTrashed()->count();
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->query()
            ->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ')
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'hidden' => (int) ($row->hidden ?? 0),
            'deleted' => (int) ($row->deleted ?? 0),
        ];
    }

    private function countByActiveStatus(bool $isActive): int
    {
        return $this->model->query()->where('is_active', $isActive)->count();
    }

    private function mapToEntity(TempleEventCategoryModel $m): TempleEventCategoryEntity
    {
        return TempleEventCategoryEntity::reconstitute([
            'id' => (int) $m->id,
            'slug' => $m->slug,
            'event_category_name' => (string) $m->event_category_name,
            'description' => $m->description,
            'is_active' => (bool) $m->is_active,
            'display_order' => (int) $m->display_order,
            'version' => (int) ($m->version ?? 1),
            'deleted_at' => $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            'created_at' => $m->created_at ? Carbon::parse($m->created_at) : null,
            'updated_at' => $m->updated_at ? Carbon::parse($m->updated_at) : null,
            'created_by' => $m->created_by !== null ? (int) $m->created_by : null,
            'updated_by' => $m->updated_by !== null ? (int) $m->updated_by : null,
        ]);
    }
}
