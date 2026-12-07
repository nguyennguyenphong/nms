<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleEventCategory as TempleEventCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleEventCategoryRepositoryImpl implements TempleEventCategoryRepositoryInterface
{
    private const CONCURRENCY_MESSAGE = 'Data has been updated by another session. Please reload and try again.';

    private const ALLOWED_SORTS = [
        'id',
        'event_category_name',
        'slug',
        'display_order',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    public function __construct(
        protected TempleEventCategoryModel $model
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
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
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
            $this->applySearchFilter($query, (string) $filters['search']);
        }

        $this->applySorting($query, $filters);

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

    private function applySearchFilter(Builder $query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            }

            $q->orWhere('event_category_name', 'like', $search)
                ->orWhere('slug', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('display_order', 'like', $search)
                ->orWhere('created_at', 'like', $search)
                ->orWhere('updated_at', 'like', $search);

            $this->applyStatusFilter($q, $rawSearch);
            $this->applyUserRelationSearch($q, 'creator', $search, $rawSearch);
            $this->applyUserRelationSearch($q, 'updater', $search, $rawSearch);
            $this->applyDateFilter($q, $rawSearch);
        });
    }

    private function applyStatusFilter(Builder $query, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $query->orWhere('is_active', true);
        } elseif (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $query->orWhere('is_active', false);
        }
    }

    private function applyUserRelationSearch(Builder $query, string $relation, string $search, string $rawSearch): void
    {
        $query->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
            $userQuery->where('username', 'like', $search)
                ->orWhere('email', 'like', $search)
                ->orWhere('phone', 'like', $search);

            if (is_numeric($rawSearch)) {
                $userQuery->orWhere('id', (int) $rawSearch);
            }
        });
    }

    private function applyDateFilter(Builder $query, string $rawSearch): void
    {
        $pattern = $this->extractDatePattern($rawSearch);
        if ($pattern === null) {
            return;
        }

        $likePattern = '%'.$pattern.'%';
        $query->orWhere('created_at', 'like', $likePattern)
            ->orWhere('updated_at', 'like', $likePattern);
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
     * @param  array<string, mixed>  $filters
     */
    private function applySorting(Builder $query, array $filters): void
    {
        $sortBy = (string) ($filters['sort_by'] ?? 'updated_at');
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'desc' ? 'desc' : 'asc';

        if (! in_array($sortBy, self::ALLOWED_SORTS, true)) {
            $sortBy = 'updated_at';
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        if ($sortBy !== 'id') {
            $query->orderByDesc('id');
        }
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
