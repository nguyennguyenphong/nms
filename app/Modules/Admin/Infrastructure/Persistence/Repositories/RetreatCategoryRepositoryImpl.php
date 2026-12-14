<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\RetreatCategory as RetreatCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Repository implementation for managing Retreat Categories.
 */
class RetreatCategoryRepositoryImpl extends BaseRepository implements RetreatCategoryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    protected RetreatCategoryModel $model;

    public function __construct(RetreatCategoryModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, RetreatCategoryEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, RetreatCategoryModel> $models */
        $models = $this->model
            ->newQuery()
            ->with(['creator', 'updater'])
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (RetreatCategoryModel $model): RetreatCategoryEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        $attributes = [
            'slug' => method_exists($entity, 'getSlug') ? $entity->getSlug() : null,
            'retreat_category_name' => $entity->getRetreatCategoryName(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'version' => 1,
            'created_by' => $entity->getAudit()->getCreatedBy(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->loadMissing(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): RetreatCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('RetreatCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(RetreatCategoryEntity $entity): RetreatCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('RetreatCategory with identifier not found: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);
        if ($expectedVersion !== null) {
            $this->assertOptimisticLock($dbVersion, $expectedVersion);
        }

        $affected = $this->model->query()
            ->where('id', $model->id)
            ->where('version', $dbVersion)
            ->update(['version' => $dbVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        $model->fill([
            'retreat_category_name' => $entity->getRetreatCategoryName(),
            'description' => $entity->getDescription(),
            'slug' => $entity->getSlug(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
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
            throw new NotFoundException('RetreatCategory with identifier not found: '.$id);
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
            $this->applySearchFilter($query, (string) $filters['search']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active']);
        }

        $this->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (RetreatCategoryModel $model): RetreatCategoryEntity => $this->mapToEntity($model));
    }

    /**
     * @param  Builder<RetreatCategoryModel>  $query
     */
    private function applySearchFilter(Builder $query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $subQuery) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $subQuery->where('id', (int) $rawSearch)
                    ->orWhere('display_order', (int) $rawSearch);
            }

            $subQuery->orWhere('retreat_category_name', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('slug', 'like', $search);

            $this->applyActiveStatusCondition($subQuery, $rawSearch);
            $this->applyRelationConditions($subQuery, $search, $rawSearch);
            $this->applyDateConditions($subQuery, $rawSearch);
        });
    }

    /**
     * @param  Builder<RetreatCategoryModel>  $subQuery
     */
    private function applyActiveStatusCondition(Builder $subQuery, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $subQuery->orWhere('is_active', true);
        } elseif (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $subQuery->orWhere('is_active', false);
        }
    }

    /**
     * @param  Builder<RetreatCategoryModel>  $subQuery
     */
    private function applyRelationConditions(Builder $subQuery, string $search, string $rawSearch): void
    {
        foreach (['creator', 'updater'] as $relation) {
            $subQuery->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
                $userQuery->where(function (Builder $nestedQuery) use ($search, $rawSearch): void {
                    $nestedQuery->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search);

                    if (is_numeric($rawSearch)) {
                        $nestedQuery->orWhere('id', (int) $rawSearch);
                    }
                });
            });
        }
    }

    /**
     * @param  Builder<RetreatCategoryModel>  $subQuery
     */
    private function applyDateConditions(Builder $subQuery, string $rawSearch): void
    {
        $datePattern = $this->extractDatePattern($rawSearch);
        if ($datePattern === null) {
            return;
        }

        $like = '%'.$datePattern.'%';
        $subQuery->orWhere('created_at', 'like', $like)
            ->orWhere('updated_at', 'like', $like);
    }

    private function extractDatePattern(string $rawSearch): ?string
    {
        $pattern = null;

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
            $pattern = "{$matches[3]}-{$month}-{$day}{$time}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $pattern = "-{$month}-{$day}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
            $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $pattern = "{$matches[2]}-{$month}";
        }

        return $pattern;
    }

    /**
     * @param  Builder<RetreatCategoryModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applySorting(Builder $query, array $filters): void
    {
        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = ($filters['sort_dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = ['id', 'retreat_category_name', 'slug', 'display_order', 'is_active', 'created_at', 'updated_at', 'created_by', 'updated_by'];
        $column = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'display_order';

        $query->orderBy($column, $sortDir);
    }

    public function findByDisplayOrder(int $displayOrder): ?RetreatCategoryEntity
    {
        $model = $this->model->query()->where('display_order', $displayOrder)->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalActiveCategories(): int
    {
        return $this->countByActiveStatus(true);
    }

    public function getTotalRetreatCategories(): int
    {
        return $this->getTotalCategories();
    }

    public function getTotalDeletedCategories(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenCategories(): int
    {
        return $this->countByActiveStatus(false);
    }

    private function mapToEntity(RetreatCategoryModel $model): RetreatCategoryEntity
    {
        return RetreatCategoryEntity::reconstitute([
            'id' => (int) $model->id,
            'retreat_category_name' => (string) $model->retreat_category_name,
            'display_order' => (int) $model->display_order,
            'is_active' => (bool) $model->is_active,
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $this->parseNullableInt($model->created_by),
            'updated_by' => $this->parseNullableInt($model->updated_by),
            'created_name' => $model->creator?->username ?? ($model->creator?->id ? (string) $model->creator->id : '-'),
            'updated_name' => $model->updater?->username ?? ($model->updater?->id ? (string) $model->updater->id : '-'),
            'slug' => $model->slug,
            'version' => (int) ($model->version ?? 1),
            'description' => $model->description,
        ]);
    }
}
