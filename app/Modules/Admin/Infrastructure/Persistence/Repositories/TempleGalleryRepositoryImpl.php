<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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

        return $query->get()
            ->map(fn ($m) => $this->mapToEntity($m))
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
            'event_date' => $entity->getEventDate()?->format('Y-m-d'),
            'location' => $entity->getLocation(),
            'photographer' => $entity->getPhotographer(),
            'status' => $entity->getStatus(),
            'is_featured' => $entity->getIsFeatured(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => 1,
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getCode())) {
            $attributes['code'] = $entity->getCode();
        }

        $model = $this->model->create($attributes);
        $model->load(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleGalleryEntity
    {
        $model = $this->model->query()
            ->with(['category', 'creator', 'updater', 'photos', 'videos'])
            ->where('code', $code)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGallery not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleGalleryEntity $entity): TempleGalleryEntity
    {
        $model = $this->model->query()
            ->with(['category', 'creator', 'updater', 'photos', 'videos'])
            ->where('code', $entity->getCode())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleGallery not found by code: '.$entity->getCode());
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
            'event_date' => $entity->getEventDate()?->format('Y-m-d'),
            'location' => $entity->getLocation(),
            'photographer' => $entity->getPhotographer(),
            'status' => $entity->getStatus(),
            'is_featured' => $entity->getIsFeatured(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->load(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleGallery not found by code: '.$code);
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
                    ->orWhere('code', 'like', $search)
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
            $query->where('is_featured', (int) $filters['is_featured']);
        }

        $sortBy = $filters['sortBy'] ?? 'created_at';
        $sortDirection = $filters['sortDirection'] ?? 'desc';
        $allowedSorts = ['id', 'code', 'title', 'gallery_category_id', 'status', 'is_featured', 'display_order', 'view_count', 'event_date', 'created_at'];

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
        return $this->model->query()->where('is_featured', 1)->count();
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
                'code' => $p->code,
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
                'code' => $v->code,
                'file_path' => $v->file_path,
                'url' => str_starts_with($v->file_path, 'http') ? $v->file_path : asset($v->file_path),
                'title' => $v->title,
                'file_size' => $v->file_size,
                'display_order' => $v->display_order,
            ])->all()
            : [];

        return new TempleGalleryEntity(
            id: $m->id,
            code: $m->code,
            gallery_category_id: $m->gallery_category_id,
            title: $m->title,
            slug: $m->slug,
            description: $m->description,
            content: $m->content,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            event_date: $m->event_date,
            location: $m->location,
            photographer: $m->photographer,
            status: $m->status,
            is_featured: (int) $m->is_featured,
            display_order: (int) $m->display_order,
            view_count: (int) $m->view_count,
            like_count: (int) $m->like_count,
            share_count: (int) $m->share_count,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at,
            created_at: $m->created_at,
            updated_at: $m->updated_at,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            category_name: $m->category?->gallery_category_name,
            category_code: $m->category?->code,
            created_name: $m->creator?->username ?? $m->creator?->code ?? '-',
            created_code: $m->creator?->code,
            updated_name: $m->updater?->username ?? $m->updater?->code ?? '-',
            updated_code: $m->updater?->code,
            photos: $photos,
            videos: $videos
        );
    }
}
