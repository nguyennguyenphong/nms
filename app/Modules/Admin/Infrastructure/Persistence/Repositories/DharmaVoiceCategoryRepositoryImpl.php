<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DharmaVoiceCategory as DharmaVoiceCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class DharmaVoiceCategoryRepositoryImpl implements DharmaVoiceCategoryRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater'];

    protected DharmaVoiceCategoryModel $model;

    public function __construct(DharmaVoiceCategoryModel $model)
    {
        $this->model = $model;
    }

    public function getAll(bool $onlyActive = false): array
    {
        /** @var Collection<int, DharmaVoiceCategoryModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->when($onlyActive, fn ($query) => $query->where('is_active', true))
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity => $this->mapToEntity($model))
            ->all();
    }

    public function getActive(): array
    {
        /** @var Collection<int, DharmaVoiceCategoryModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        $audit = $entity->getAudit();
        $attributes = [
            'dharma_category_name' => $entity->getDharmaCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'version' => 1,
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): DharmaVoiceCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoiceCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function findByDisplayOrder(int $displayOrder): ?DharmaVoiceCategoryEntity
    {
        $m = $this->model->query()->with(self::RELATIONS)->where('display_order', $displayOrder)->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
    }

    public function update(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoiceCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'dharma_category_name' => $entity->getDharmaCategoryName(),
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
            throw new NotFoundException('DharmaVoiceCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = ($filters['sort_dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $allowedSorts = [
            'id',
            'dharma_category_name',
            'slug',
            'display_order',
            'is_active',
            'created_at',
            'updated_at',
            'created_by',
            'updated_by',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'display_order',
            $sortDir
        );

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DharmaVoiceCategoryModel $m): DharmaVoiceCategoryEntity => $this->mapToEntity($m));
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return [
            'total' => $this->getTotalCategories(),
            'active' => $this->getTotalActiveCategories(),
            'hidden' => $this->getTotalHiddenCategories(),
            'deleted' => $this->getTotalDeletedCategories(),
        ];
    }

    private function applySearchFilter($query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function ($q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            } else {
                $q->whereRaw('1 = 0');
            }

            $q->orWhere('dharma_category_name', 'like', $search)
                ->orWhere('slug', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('display_order', 'like', $search)
                ->orWhere('created_at', 'like', $search)
                ->orWhere('updated_at', 'like', $search);

            $this->applyActiveStatusSearch($q, $rawSearch);
            $this->applyRelationSearch($q, 'creator', $search, $rawSearch);
            $this->applyRelationSearch($q, 'updater', $search, $rawSearch);
            $this->applyDateSearch($q, $rawSearch);
        });
    }

    private function applyActiveStatusSearch($query, string $rawSearch): void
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

    private function applyRelationSearch($query, string $relation, string $search, string $rawSearch): void
    {
        $query->orWhereHas($relation, function ($relQuery) use ($search, $rawSearch): void {
            $relQuery->where('username', 'like', $search)
                ->orWhere('email', 'like', $search)
                ->orWhere('phone', 'like', $search);

            if (is_numeric($rawSearch)) {
                $relQuery->orWhere('id', (int) $rawSearch);
            }
        });
    }

    private function applyDateSearch($query, string $rawSearch): void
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

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalActiveCategories(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    public function getTotalDeletedCategories(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenCategories(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->getTotalDeletedCategories();
    }

    public function getTotalHiddenData(): int
    {
        return $this->getTotalHiddenCategories();
    }

    private function mapToEntity(DharmaVoiceCategoryModel $m): DharmaVoiceCategoryEntity
    {
        return DharmaVoiceCategoryEntity::reconstitute([
            'id' => $m->id,
            'dharma_category_name' => $m->dharma_category_name,
            'slug' => $m->slug,
            'description' => $m->description,
            'display_order' => $m->display_order,
            'is_active' => $m->is_active,
            'version' => $m->version ?? 1,
            'deleted_at' => $m->deleted_at,
            'created_at' => $m->created_at,
            'updated_at' => $m->updated_at,
            'created_by' => $m->created_by,
            'updated_by' => $m->updated_by,
        ]);
    }
}
