<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleGalleryCategoryRepositoryImpl implements TempleGalleryCategoryRepositoryInterface
{
    private const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

    public function __construct(
        protected TempleGalleryCategoryModel $model,
        private readonly TempleGalleryCategoryQueryHelper $queryHelper = new TempleGalleryCategoryQueryHelper,
    ) {}

    /**
     * @return list<TempleGalleryCategoryEntity>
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
     * @return list<TempleGalleryCategoryEntity>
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
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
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

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(self::CONCURRENCY_MESSAGE);
        }

        $model->fill([
            'parent_id' => $entity->getParentId(),
            'gallery_category_name' => $entity->getGalleryCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'cover_image' => $entity->getCoverImage(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getUpdatedBy(),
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

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleGalleryCategoryModel $m): TempleGalleryCategoryEntity => $this->mapToEntity($m));
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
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

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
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

    /**
     * @return list<TempleGalleryCategoryEntity>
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
     * @return list<TempleGalleryCategoryEntity>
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

    protected function mapToEntity(TempleGalleryCategoryModel $m): TempleGalleryCategoryEntity
    {
        return new TempleGalleryCategoryEntity(
            id: (int) $m->id,
            parent_id: $m->parent_id !== null ? (int) $m->parent_id : null,
            slug: (string) $m->slug,
            gallery_category_name: (string) $m->gallery_category_name,
            description: $m->description,
            cover_image: $m->cover_image,
            is_active: (bool) $m->is_active,
            display_order: (int) $m->display_order,
            depth_level: $m->getDepthLevel(),
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by !== null ? (int) $m->created_by : null,
            updated_by: $m->updated_by !== null ? (int) $m->updated_by : null,
            parent_name: $m->parent?->gallery_category_name,
            created_name: $m->creator?->username,
            updated_name: $m->updater?->username,
        );
    }
}
