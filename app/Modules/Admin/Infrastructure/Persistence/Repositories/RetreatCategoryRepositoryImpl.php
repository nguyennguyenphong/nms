<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\RetreatCategory as RetreatCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Repository implementation for managing Retreat Categories.
 */
class RetreatCategoryRepositoryImpl implements RetreatCategoryRepositoryInterface
{
    protected RetreatCategoryModel $model;

    public function __construct(RetreatCategoryModel $model)
    {
        $this->model = $model;
    }

    /** @return RetreatCategoryEntity[] */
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
        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $affected = $this->model->query()
            ->where('id', $model->id)
            ->where('version', $dbVersion)
            ->update(['version' => $dbVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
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

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (RetreatCategoryModel $m): RetreatCategoryEntity => $this->mapToEntity($m));
    }

    private function applySearchFilter($query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function ($q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch)
                    ->orWhere('display_order', (int) $rawSearch);
            }

            $q->orWhere('retreat_category_name', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('slug', 'like', $search);

            $this->applyActiveStatusCondition($q, $rawSearch);
            $this->applyRelationConditions($q, $search, $rawSearch);
            $this->applyDateConditions($q, $rawSearch);
        });
    }

    private function applyActiveStatusCondition($q, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $q->orWhere('is_active', true);
        } elseif (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $q->orWhere('is_active', false);
        }
    }

    private function applyRelationConditions($q, string $search, string $rawSearch): void
    {
        foreach (['creator', 'updater'] as $relation) {
            $q->orWhereHas($relation, function ($userQuery) use ($search, $rawSearch): void {
                $userQuery->where(function ($sub) use ($search, $rawSearch): void {
                    $sub->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search);

                    if (is_numeric($rawSearch)) {
                        $sub->orWhere('id', (int) $rawSearch);
                    }
                });
            });
        }
    }

    private function applyDateConditions($q, string $rawSearch): void
    {
        $datePattern = $this->extractDatePattern($rawSearch);
        if ($datePattern === null) {
            return;
        }

        $like = '%'.$datePattern.'%';
        $q->orWhere('created_at', 'like', $like)
            ->orWhere('updated_at', 'like', $like);
    }

    private function extractDatePattern(string $rawSearch): ?string
    {
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $time = ! empty($m[4]) ? ' '.$m[4] : '';

            return "{$m[3]}-{$month}-{$day}{$time}";
        }

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $m)) {
            $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($m[2], 2, '0', STR_PAD_LEFT);

            return "-{$month}-{$day}";
        }

        if (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $m)) {
            $month = str_pad($m[1], 2, '0', STR_PAD_LEFT);

            return "{$m[2]}-{$month}";
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applySorting($query, array $filters): void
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

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalActiveCategories(): int
    {
        return $this->model->query()->where('is_active', true)->count();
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
        return $this->model->query()->where('is_active', false)->count();
    }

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

    private function mapToEntity(RetreatCategoryModel $m): RetreatCategoryEntity
    {
        return RetreatCategoryEntity::reconstitute([
            'id' => (int) $m->id,
            'retreat_category_name' => (string) $m->retreat_category_name,
            'display_order' => (int) $m->display_order,
            'is_active' => (bool) $m->is_active,
            'deleted_at' => $m->deleted_at,
            'created_at' => $m->created_at,
            'updated_at' => $m->updated_at,
            'created_by' => $m->created_by !== null ? (int) $m->created_by : null,
            'updated_by' => $m->updated_by !== null ? (int) $m->updated_by : null,
            'created_name' => $m->creator?->username ?? ($m->creator?->id ? (string) $m->creator->id : '-'),
            'updated_name' => $m->updater?->username ?? ($m->updater?->id ? (string) $m->updater->id : '-'),
            'slug' => $m->slug,
            'version' => (int) ($m->version ?? 1),
            'description' => $m->description,
        ]);
    }
}
