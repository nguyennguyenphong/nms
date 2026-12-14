<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleGalleryRepositoryImpl extends BaseRepository implements TempleGalleryRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    protected const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

    public function __construct(
        protected TempleGalleryModel $model
    ) {}

    /**
     * @return array<int, TempleGalleryEntity>
     */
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
            ->map(fn (TempleGalleryModel $model): TempleGalleryEntity => $this->mapToEntity($model))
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

        if ($expectedVersion !== null) {
            $this->assertOptimisticLock($dbVersion, $expectedVersion);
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

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['category', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.trim((string) $filters['search']).'%';
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', $search)
                    ->orWhere(function ($idQuery) use ($search): void {
                        $searchId = trim($search, '%');
                        if (is_numeric($searchId)) {
                            $idQuery->where('id', (int) $searchId);
                        }
                    })
                    ->orWhere('location', 'like', $search)
                    ->orWhere('photographer', 'like', $search)
                    ->orWhereHas('category', function ($categoryQuery) use ($search): void {
                        $categoryQuery->where('gallery_category_name', 'like', $search);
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
        $allowedSorts = ['id', 'title', 'gallery_category_id', 'status', 'is_featured', 'display_order', 'view_count', 'event_date', 'created_at'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDirection === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);
        $paginator = $query->paginate($perPage);

        $paginator->getCollection()->transform(fn (TempleGalleryModel $model): TempleGalleryEntity => $this->mapToEntity($model));

        return $paginator;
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

    public function getItemsCount(int $galleryId): int
    {
        return TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->count();
    }

    protected function mapToEntity(TempleGalleryModel $model): TempleGalleryEntity
    {
        $photos = $model->relationLoaded('photos')
            ? $model->photos->map(fn ($photo): array => [
                'id' => $photo->id,
                'file_path' => $photo->file_path,
                'url' => str_starts_with((string) $photo->file_path, 'http') ? $photo->file_path : asset($photo->file_path),
                'title' => $photo->title,
                'file_size' => $photo->file_size,
                'display_order' => $photo->display_order,
            ])->all()
            : [];

        $videos = $model->relationLoaded('videos')
            ? $model->videos->map(fn ($video): array => [
                'id' => $video->id,
                'file_path' => $video->file_path,
                'url' => str_starts_with((string) $video->file_path, 'http') ? $video->file_path : asset($video->file_path),
                'title' => $video->title,
                'file_size' => $video->file_size,
                'display_order' => $video->display_order,
            ])->all()
            : [];

        return TempleGalleryEntity::reconstitute([
            'id' => $model->id,
            'gallery_category_id' => $model->gallery_category_id,
            'title' => $model->title,
            'slug' => $model->slug,
            'description' => $model->description,
            'content' => $model->content,
            'thumbnail' => $model->thumbnail,
            'banner' => $model->banner,
            'event_date' => $model->event_date,
            'location' => $model->location,
            'photographer' => $model->photographer,
            'status' => $model->status,
            'is_featured' => $model->is_featured,
            'display_order' => (int) $model->display_order,
            'view_count' => (int) $model->view_count,
            'like_count' => (int) $model->like_count,
            'share_count' => (int) $model->share_count,
            'version' => (int) ($model->version ?? 1),
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $model->created_by,
            'updated_by' => $model->updated_by,
            'category_name' => $model->category?->gallery_category_name,
            'created_name' => $model->creator?->username ?? ($model->creator?->id ? (string) $model->creator->id : '-'),
            'updated_name' => $model->updater?->username ?? ($model->updater?->id ? (string) $model->updater->id : '-'),
            'photos' => $photos,
            'videos' => $videos,
        ]);
    }
}
