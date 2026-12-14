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

    protected TempleGalleryQueryHelper $queryHelper;

    public function __construct(
        protected TempleGalleryModel $model,
        ?TempleGalleryQueryHelper $queryHelper = null,
    ) {
        $this->queryHelper = $queryHelper ?? new TempleGalleryQueryHelper;
    }

    /**
     * @return list<TempleGalleryEntity>
     */
    public function getAll(bool $onlyPublished = false): array
    {
        $query = $this->model->newQuery()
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
            ->values()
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
            'created_by' => $entity->getAudit()->getCreatedBy(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ];

        $model = $this->model->newQuery()->create($attributes);
        $model->load(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleGalleryEntity
    {
        $model = $this->model->newQuery()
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
        $model = $this->model->newQuery()
            ->with(['category', 'creator', 'updater', 'photos', 'videos'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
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
            'event_date' => $entity->getEventDate()?->format('Y-m-d'),
            'location' => $entity->getLocation(),
            'photographer' => $entity->getPhotographer(),
            'status' => $entity->getStatus(),
            'is_featured' => $entity->getIsFeatured(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);

        $model->save();
        $model->loadMissing(['category', 'creator', 'updater', 'photos', 'videos']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->newQuery()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleGallery with identifier not found');
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with(['category', 'creator', 'updater', 'photos', 'videos']);

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (TempleGalleryModel $m): TempleGalleryEntity => $this->mapToEntity($m));
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->newQuery()->max('display_order') ?? 0);
    }

    public function getTotalGalleries(): int
    {
        return $this->getStats()['total'];
    }

    public function getPublishedGalleriesCount(): int
    {
        return $this->getStats()['active'];
    }

    public function getDraftGalleriesCount(): int
    {
        return $this->getStats()['hidden'];
    }

    public function getFeaturedGalleriesCount(): int
    {
        return $this->getStats()['featured'];
    }

    public function getItemsCount(int $galleryId): int
    {
        return TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->count();
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, featured: int}
     */
    public function getStats(): array
    {
        $row = $this->model->newQuery()
            ->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total_count,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'published' THEN 1 END) as active_count,
                COUNT(CASE WHEN deleted_at IS NULL AND status != 'published' THEN 1 END) as hidden_count,
                COUNT(CASE WHEN deleted_at IS NULL AND is_featured = true THEN 1 END) as featured_count,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted_count
            ")
            ->first();

        return [
            'total' => (int) ($row->total_count ?? 0),
            'active' => (int) ($row->active_count ?? 0),
            'hidden' => (int) ($row->hidden_count ?? 0),
            'featured' => (int) ($row->featured_count ?? 0),
            'deleted' => (int) ($row->deleted_count ?? 0),
        ];
    }

    /**
     * @return array{total: int, published: int, draft: int, featured: int, deleted: int}
     */
    public function getMetrics(): array
    {
        $stats = $this->getStats();

        return [
            'total' => $stats['total'],
            'published' => $stats['active'],
            'draft' => $stats['hidden'],
            'featured' => $stats['featured'],
            'deleted' => $stats['deleted'],
        ];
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
