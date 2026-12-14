<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DharmaVoiceCategory as DharmaVoiceCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class DharmaVoiceCategoryRepositoryImpl extends BaseRepository implements DharmaVoiceCategoryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    private const RELATIONS = ['creator', 'updater'];

    protected DharmaVoiceCategoryModel $model;

    public function __construct(DharmaVoiceCategoryModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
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

    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
    public function getActive(): array
    {
        /** @var Collection<int, DharmaVoiceCategoryModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity => $this->mapToEntity($model))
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
        $model = $this->model->query()->with(self::RELATIONS)->where('display_order', $displayOrder)->first();

        return $model ? $this->mapToEntity($model) : null;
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

        if ($expectedVersion !== null) {
            $this->assertOptimisticLock($dbVersion, $expectedVersion);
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

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, DharmaVoiceCategoryEntity>
     */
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

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity => $this->mapToEntity($model));
    }

    private function applySearchFilter($query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function ($subQuery) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $subQuery->where('id', (int) $rawSearch);
            } else {
                $subQuery->whereRaw('1 = 0');
            }

            $subQuery->orWhere('dharma_category_name', 'like', $search)
                ->orWhere('slug', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('display_order', 'like', $search)
                ->orWhere('created_at', 'like', $search)
                ->orWhere('updated_at', 'like', $search);

            $this->applyActiveStatusSearch($subQuery, $rawSearch);
            $this->applyRelationSearch($subQuery, 'creator', $search, $rawSearch);
            $this->applyRelationSearch($subQuery, 'updater', $search, $rawSearch);
            $this->applyDateSearch($subQuery, $rawSearch);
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
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches) => sprintf('%s-%02d-%02d%s', $matches[3], (int) $matches[2], (int) $matches[1], ! empty($matches[4]) ? ' '.$matches[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches) => sprintf('-%02d-%02d', (int) $matches[2], (int) $matches[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches) => sprintf('%s-%02d', $matches[2], (int) $matches[1]),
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
        return $this->countByActiveStatus(true);
    }

    public function getTotalDeletedCategories(): int
    {
        return $this->getTotalDeletedData();
    }

    public function getTotalHiddenCategories(): int
    {
        return $this->countByActiveStatus(false);
    }

    public function getTotalHiddenData(): int
    {
        return $this->getTotalHiddenCategories();
    }

    private function mapToEntity(DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity
    {
        return DharmaVoiceCategoryEntity::reconstitute([
            'id' => $model->id,
            'dharma_category_name' => $model->dharma_category_name,
            'slug' => $model->slug,
            'description' => $model->description,
            'display_order' => $model->display_order,
            'is_active' => $model->is_active,
            'version' => $model->version ?? 1,
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $model->created_by,
            'updated_by' => $model->updated_by,
        ]);
    }
}
