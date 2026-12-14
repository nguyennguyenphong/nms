<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleGalleryRepositoryImpl implements TempleGalleryRepositoryInterface
{
    public function __construct(
        protected TempleGalleryModel $model
    ) {}

    public function getAll(bool $onlyPublished = false): array
    {
        $query = $this->model->query()
            ->with(['category', 'creator', 'updater'])
            ->orderBy('display_order', 'asc')
            ->orderBy('created_at', 'desc');

        if ($onlyPublished) {
            $query->where('status', 'published');
        }

        /** @var Collection<int, TempleGalleryModel> $models */
        $models = $query->get();

        return $models
            ->map(fn (TempleGalleryModel $model): TempleGalleryEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleGalleryEntity $entity): TempleGalleryEntity
    {
        $attributes = [
            'gallery_category_id' => $entity->getGalleryCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'event_date' => $entity->getEventDate()?->format('d-m-Y'),
            'location' => $entity->getLocation(),
            'photographer' => $entity->getPhotographer(),
            'status' => $entity->getStatus(),
            'is_featured' => $entity->getIsFeatured(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => 1,
            'created_by' => $entity->getAudit()->getCreatedBy(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->load(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleGalleryEntity
    {
        $model = $this->model->query()
            ->with(['category', 'creator', 'updater', 'photos', 'videos'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGallery not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleGalleryEntity $entity): TempleGalleryEntity
    {
        $model = $this->model->query()
            ->with(['category', 'creator', 'updater', 'photos', 'videos'])
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGallery not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $model->fill([
            'gallery_category_id' => $entity->getGalleryCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'event_date' => $entity->getEventDate()?->format('d-m-Y'),
            'location' => $entity->getLocation(),
            'photographer' => $entity->getPhotographer(),
            'status' => $entity->getStatus(),
            'is_featured' => $entity->getIsFeatured(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->load(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleGallery not found with ID: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['category', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.trim($filters['search']).'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere(function ($idQuery) use ($search): void {
                        $searchId = trim((string) $search, '%');
                        if (is_numeric($searchId)) {
                            $idQuery->where('id', (int) $searchId);
                        }
                    })
                    ->orWhere('location', 'like', $search)
                    ->orWhere('photographer', 'like', $search)
                    ->orWhereHas('category', function ($cq) use ($search) {
                        $cq->where('gallery_category_name', 'like', $search);
                    });
            });
        }

        if (! empty($filters['gallery_category_id'])) {
            $query->where('gallery_category_id', (int) $filters['gallery_category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '' && $filters['is_featured'] !== null) {
            $query->where('is_featured', filter_var($filters['is_featured'], FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $filters['sortBy'] ?? 'created_at';
        $sortDirection = $filters['sortDirection'] ?? 'desc';
        $allowedSorts = ['id', 'id', 'title', 'gallery_category_id', 'status', 'is_featured', 'display_order', 'view_count', 'event_date', 'created_at'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDirection === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $paginator = $query->paginate($perPage);

        $paginator->getCollection()->transform(fn ($m) => $this->mapToEntity($m));

        return $paginator;
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
    }

    public function getTotalGalleries(): int
    {
        return $this->model->query()->count();
    }

    public function getPublishedGalleriesCount(): int
    {
        return $this->model->query()->where('status', 'published')->count();
    }

    public function getDraftGalleriesCount(): int
    {
        return $this->model->query()->where('status', 'draft')->count();
    }

    public function getFeaturedGalleriesCount(): int
    {
        return $this->model->query()->where('is_featured', true)->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getItemsCount(int $galleryId): int
    {
        return TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->count();
    }

    protected function mapToEntity(TempleGalleryModel $m): TempleGalleryEntity
    {
        $photos = $m->relationLoaded('photos')
            ? $m->photos->map(fn ($p) => [
                'id' => $p->id,
                'file_path' => $p->file_path,
                'url' => str_starts_with($p->file_path, 'http') ? $p->file_path : asset($p->file_path),
                'title' => $p->title,
                'file_size' => $p->file_size,
                'display_order' => $p->display_order,
            ])->all()
            : [];

        $videos = $m->relationLoaded('videos')
            ? $m->videos->map(fn ($v) => [
                'id' => $v->id,
                'file_path' => $v->file_path,
                'url' => str_starts_with($v->file_path, 'http') ? $v->file_path : asset($v->file_path),
                'title' => $v->title,
                'file_size' => $v->file_size,
                'display_order' => $v->display_order,
            ])->all()
            : [];

        return TempleGalleryEntity::reconstitute([
            'id' => $m->id,
            'gallery_category_id' => $m->gallery_category_id,
            'title' => $m->title,
            'slug' => $m->slug,
            'description' => $m->description,
            'content' => $m->content,
            'thumbnail' => $m->thumbnail,
            'banner' => $m->banner,
            'event_date' => $m->event_date,
            'location' => $m->location,
            'photographer' => $m->photographer,
            'status' => $m->status,
            'is_featured' => $m->is_featured,
            'display_order' => (int) $m->display_order,
            'view_count' => (int) $m->view_count,
            'like_count' => (int) $m->like_count,
            'share_count' => (int) $m->share_count,
            'version' => (int) ($m->version ?? 1),
            'deleted_at' => $m->deleted_at,
            'created_at' => $m->created_at,
            'updated_at' => $m->updated_at,
            'created_by' => $m->created_by,
            'updated_by' => $m->updated_by,
            'category_name' => $m->category?->gallery_category_name,
            'created_name' => $m->creator?->username ?? ($m->creator?->id ? (string) $m->creator->id : '-'),
            'updated_name' => $m->updater?->username ?? ($m->updater?->id ? (string) $m->updater->id : '-'),
            'photos' => $photos,
            'videos' => $videos,
        ]);
    }
}
