<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class TempleGalleryCategoryRepositoryImpl implements TempleGalleryCategoryRepositoryInterface
{
    public function __construct(
        protected TempleGalleryCategoryModel $model
    ) {}

    public function getAll(bool $onlyActive = false): array
    {
        $query = $this->model->query()
            ->with(['parent', 'creator', 'updater'])
            ->orderByDesc('updated_at');

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $query->get();

        return $models
            ->map(fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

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

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->load(['parent', 'creator', 'updater']);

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
        $model = $this->model->query()
            ->with(['parent', 'creator', 'updater'])
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGalleryCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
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
        $model->load(['parent', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleGalleryCategory not found with ID: '.$id);
        }

        return (bool) $model->delete();
    }

    /**
     * @return LengthAwarePaginator<int, TempleGalleryCategoryEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['parent', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.trim($filters['search']).'%';
            $query->where(function ($q) use ($search) {
                $q->where('gallery_category_name', 'like', $search)
                    ->orWhere(function ($idQuery) use ($search): void {
                        $searchId = trim((string) $search, '%');
                        if (is_numeric($searchId)) {
                            $idQuery->where('id', (int) $searchId);
                        }
                    })
                    ->orWhere('description', 'like', $search)
                    ->orWhereHas('parent', function ($pq) use ($search) {
                        $pq->where('gallery_category_name', 'like', $search);
                    });
            });
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '' && $filters['is_active'] !== null) {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        if (! empty($filters['parent_id'])) {
            if ($filters['parent_id'] === 'root') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', (int) $filters['parent_id']);
            }
        }

        $sortBy = $filters['sortBy'] ?? 'display_order';
        $sortDirection = $filters['sortDirection'] ?? 'asc';
        $allowedSorts = ['id', 'id', 'gallery_category_name', 'parent_id', 'display_order', 'is_active', 'created_at', 'updated_at'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDirection === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $paginator = $query->paginate($perPage);

        $paginator = $query->paginate($perPage);

        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $paginator->getCollection();

        /** @var Collection<int, TempleGalleryCategoryEntity> $entities */
        $entities = $models
            ->toBase()
            ->map(
                fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity =>
                    $this->mapToEntity($model)
            );

        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $paginator->getCollection();

        /** @var array<int, TempleGalleryCategoryEntity> $entities */
        $entities = [];

        foreach ($models as $model) {
            $entities[] = $this->mapToEntity($model);
        }

        /** @var LengthAwarePaginator<int, TempleGalleryCategoryEntity> $result */
        $result = new LengthAwarePaginator(
            $entities,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            [
                'path' => $paginator->path(),
                'query' => $paginator->getOptions()['query'] ?? [],
            ]
        );

        return $result;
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

    public function getChildCategories(int $parentId): array
    {
        /** @var Collection<int, TempleGalleryCategoryModel> $models */
        $models = $this->model->newQuery()
            ->where('parent_id', $parentId)
            ->get();

        return $models
            ->map(
                fn (TempleGalleryCategoryModel $model): TempleGalleryCategoryEntity =>
                    $this->mapToEntity($model)
            )
            ->all();
    }

    public function getAssociatedGalleries(int $categoryId): array
    {
        return TempleGallery::query()
            ->where('gallery_category_id', $categoryId)
            ->get(['title', 'id'])
            ->toArray();
    }

    public function getAvailableParents(?int $excludeId = null): array
    {
        $query = $this->model->newQuery()
            ->where('is_active', true)
            ->where(function ($query) {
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

        $entities = [];

        foreach ($models as $model) {
            $entities[] = $this->mapToEntity($model);
        }

        return $entities;
    }

    protected function mapToEntity(TempleGalleryCategoryModel $m): TempleGalleryCategoryEntity
    {
        return new TempleGalleryCategoryEntity(
            id: $m->id,
            parent_id: $m->parent_id,
            slug: $m->slug,
            gallery_category_name: $m->gallery_category_name,
            description: $m->description,
            cover_image: $m->cover_image,
            is_active: (int) $m->is_active,
            display_order: (int) $m->display_order,
            depth_level: $m->getDepthLevel(),
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at,
            created_at: $m->created_at,
            updated_at: $m->updated_at,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            parent_name: $m->parent?->gallery_category_name,
            created_name: $m->creator?->username ?? $m->creator?->id ?? '-',
            updated_name: $m->updater?->username ?? $m->updater?->id ?? '-',
        );
    }
}
