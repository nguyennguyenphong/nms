<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleGalleryCategoryRepositoryImpl extends BaseRepository implements TempleGalleryCategoryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    protected const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

    public function __construct(
        protected TempleGalleryCategoryModel $model,
        private readonly TempleGalleryCategoryQueryHelper $queryHelper = new TempleGalleryCategoryQueryHelper,
    ) {}

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array
    {
        $query = $this->model->newQuery()
            ->with(['parent', 'creator', 'updater'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $query->get();

        return $models
            ->map(fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function getActive(): array
    {
        return $this->getAll(true);
    }

    public function create(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity
    {
        $attributes = [
            'parent_id' => $entity->getParentId(),
            'gallery_category_name' => $entity->getGalleryCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'cover_image' => $entity->getCoverImage(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => 1,
            'created_by' => $entity->getAudit()->getCreatedBy(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ];

        if ($entity->getId() > 0) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->loadMissing(['parent', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleGalleryCategoryEntity
    {
        $model = $this->model->query()
            ->with(['parent', 'creator', 'updater'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGalleryCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity
    {
        /** @var TempleGalleryCategoryModel|null $model */
        $model = $this->model->query()
            ->with(['parent', 'creator', 'updater'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGalleryCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $model->fill([
            'parent_id' => $entity->getParentId(),
            'gallery_category_name' => $entity->getGalleryCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'cover_image' => $entity->getCoverImage(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(['parent', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleGalleryCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['parent', 'creator', 'updater']);

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity => $this->mapToEntity($model));
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getActiveCategories(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    public function getHiddenCategories(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getRootCategoriesCount(): int
    {
        return $this->model->query()->whereNull('parent_id')->count();
    }

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function getChildCategories(int $parentId): array
    {
        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $this->model->newQuery()
            ->with(['parent', 'creator', 'updater'])
            ->where('parent_id', $parentId)
            ->get();

        return $models
            ->map(fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, title: string}>
     */
    public function getAssociatedGalleries(int $categoryId): array
    {
        return TempleGallery::query()
            ->where('gallery_category_id', $categoryId)
            ->orderBy('title')
            ->get(['id', 'title'])
            ->map(fn (TempleGallery $gallery): array => [
                'id' => (int) $gallery->id,
                'title' => (string) $gallery->title,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, TempleGalleryCategoryEntity>
     */
    public function getAvailableParents(?int $excludeId = null): array
    {
        $query = $this->model->newQuery()
            ->with(['parent', 'creator', 'updater'])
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
            $query->where('id', '!=', $excludeId);
        }

        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $query->get();

        return $models
            ->map(fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    protected function mapToEntity(TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity
    {
        return TempleGalleryCategoryEntity::reconstitute([
            'id' => (int) $model->id,
            'parent_id' => $this->parseNullableInt($model->parent_id),
            'slug' => (string) $model->slug,
            'gallery_category_name' => (string) $model->gallery_category_name,
            'description' => $model->description,
            'cover_image' => $model->cover_image,
            'is_active' => (bool) $model->is_active,
            'display_order' => (int) $model->display_order,
            'depth_level' => $model->getDepthLevel(),
            'version' => (int) ($model->version ?? 1),
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $this->parseNullableInt($model->created_by),
            'updated_by' => $this->parseNullableInt($model->updated_by),
            'parent_name' => $model->parent?->gallery_category_name,
            'created_name' => $model->creator?->username,
            'updated_name' => $model->updater?->username,
        ]);
    }
}
