<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleScriptureCategoryRepositoryImpl implements TempleScriptureCategoryRepositoryInterface
{
    private const RELATIONS = ['parent', 'creator', 'updater'];

    public function __construct(
        protected TempleScriptureCategoryModel $model
    ) {}

    public function getAll(): array
    {
        /** @var Collection<int, TempleScriptureCategoryModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->orderBy('display_order')
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleScriptureCategoryModel $model): TempleScriptureCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity
    {
        $audit = $entity->getAudit();
        $model = $this->model->create([
            'parent_id' => $entity->getParentId(),
            'scripture_category_name' => $entity->getScriptureCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => 1,
            'is_active' => $entity->getIsActive(),
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ]);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleScriptureCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
    }

    public function update(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory not found with ID: '.$entity->getId());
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
            'scripture_category_name' => $entity->getScriptureCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSorts = [
            'id',
            'scripture_category_name',
            'slug',
            'display_order',
            'is_active',
            'created_at',
            'updated_at',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at',
            $sortDir
        );

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleScriptureCategoryModel $m): TempleScriptureCategoryEntity => $this->mapToEntity($m));
    }

    public function getStats(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ')
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'active' => (int) ($row?->active ?? 0),
            'hidden' => (int) ($row?->hidden ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
        ];
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    private function applySearchFilter(Builder $query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            } else {
                $q->whereRaw('1 = 0');
            }

            $q->orWhere('scripture_category_name', 'like', $search)
                ->orWhere('slug', 'like', $search)
                ->orWhere('description', 'like', $search);

            $this->applyActiveStatusSearch($q, $rawSearch);
            $this->applyRelationSearch($q, 'parent', 'scripture_category_name', $search);
            $this->applyDateSearch($q, $rawSearch);
        });
    }

    private function applyActiveStatusSearch(Builder $query, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $query->orWhere('is_active', true);

            return;
        }

        if (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $query->orWhere('is_active', false);
        }
    }

    private function applyRelationSearch(Builder $query, string $relation, string $column, string $search): void
    {
        $query->orWhereHas($relation, fn (Builder $relQuery) => $relQuery->where($column, 'like', $search));
    }

    private function applyDateSearch(Builder $query, string $rawSearch): void
    {
        $formatted = match (true) {
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $m) => sprintf('%s-%02d-%02d%s', $m[3], (int) $m[2], (int) $m[1], ! empty($m[4]) ? ' '.$m[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $m) => sprintf('-%02d-%02d', (int) $m[2], (int) $m[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $m) => sprintf('%s-%02d', $m[2], (int) $m[1]),
            default => null,
        };

        if ($formatted !== null) {
            $query->orWhere('created_at', 'like', '%'.$formatted.'%')
                ->orWhere('updated_at', 'like', '%'.$formatted.'%');
        }
    }

    private function mapToEntity(TempleScriptureCategoryModel $m): TempleScriptureCategoryEntity
    {
        return TempleScriptureCategoryEntity::reconstitute([
            'id' => $m->id,
            'parent_id' => $m->parent_id,
            'scripture_category_name' => $m->scripture_category_name,
            'slug' => $m->slug,
            'description' => $m->description,
            'display_order' => $m->display_order,
            'version' => $m->version ?? 1,
            'is_active' => $m->is_active,
            'deleted_at' => $m->deleted_at,
            'created_at' => $m->created_at,
            'updated_at' => $m->updated_at,
            'created_by' => $m->created_by,
            'updated_by' => $m->updated_by,
            'parent_name' => $m->parent?->scripture_category_name,
        ]);
    }
}
