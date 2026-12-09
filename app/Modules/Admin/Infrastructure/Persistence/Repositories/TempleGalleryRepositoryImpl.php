<?php

declare(strict_types=1);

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
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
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

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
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
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $expectedVersion + 1,
            'updated_at' => now(),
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

    public function getTotalDeletedData(): int
    {
        return $this->getStats()['deleted'];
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

    protected function mapToEntity(TempleGalleryModel $m): TempleGalleryEntity
    {
        $photos = $m->relationLoaded('photos')
            ? $m->photos->map(static fn ($p): array => [
                'id' => (int) $p->id,
                'file_path' => (string) $p->file_path,
                'url' => str_starts_with((string) $p->file_path, 'http') ? (string) $p->file_path : asset((string) $p->file_path),
                'title' => $p->title,
                'file_size' => (int) ($p->file_size ?? 0),
                'display_order' => (int) ($p->display_order ?? 0),
            ])->all()
            : [];

        $videos = $m->relationLoaded('videos')
            ? $m->videos->map(static fn ($v): array => [
                'id' => (int) $v->id,
                'file_path' => (string) $v->file_path,
                'url' => str_starts_with((string) $v->file_path, 'http') ? (string) $v->file_path : asset((string) $v->file_path),
                'title' => $v->title,
                'file_size' => (int) ($v->file_size ?? 0),
                'display_order' => (int) ($v->display_order ?? 0),
            ])->all()
            : [];

        return new TempleGalleryEntity(
            id: (int) $m->id,
            gallery_category_id: (int) $m->gallery_category_id,
            title: (string) $m->title,
            slug: (string) $m->slug,
            description: $m->description,
            content: $m->content,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            event_date: $m->event_date,
            location: $m->location,
            photographer: $m->photographer,
            status: (string) $m->status,
            is_featured: (bool) $m->is_featured,
            display_order: (int) $m->display_order,
            view_count: (int) $m->view_count,
            like_count: (int) $m->like_count,
            share_count: (int) $m->share_count,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at,
            created_at: $m->created_at,
            updated_at: $m->updated_at,
            created_by: $m->created_by !== null ? (int) $m->created_by : null,
            updated_by: $m->updated_by !== null ? (int) $m->updated_by : null,
            category_name: $m->category?->gallery_category_name,
            created_name: $m->creator?->username ?? ($m->creator?->id ? (string) $m->creator->id : '-'),
            updated_name: $m->updater?->username ?? ($m->updater?->id ? (string) $m->updater->id : '-'),
            photos: $photos,
            videos: $videos,
        );
    }
}
