<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TempleGalleryService
{
    public const STATS_CACHE_KEY = 'temple_gallery_stats';

    public function __construct(
        protected TempleGalleryRepositoryInterface $repository,
        protected TempleGalleryMediaHelper $mediaHelper,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, featured: int}
     */
    public function getStats(): array
    {
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return list<TempleGalleryEntity>
     */
    public function getAll(bool $onlyPublished = false): array
    {
        return $this->repository->getAll($onlyPublished);
    }

    public function getByCode(int $id): TempleGalleryEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(TempleGalleryDTO $dto): TempleGalleryEntity
    {
        return DB::transaction(function () use ($dto): TempleGalleryEntity {
            $this->validateItemLimits(count($dto->photos), count($dto->videos));

            $displayOrder = $dto->display_order > 0
                ? $dto->display_order
                : ($this->repository->getMaxDisplayOrder() + 1);

            $slug = ! empty($dto->slug)
                ? generateSlug(new TempleGalleryModel, $dto->slug)
                : generateSlug(new TempleGalleryModel, $dto->title);

            $eventDate = ! empty($dto->event_date) ? Carbon::parse($dto->event_date) : now()->startOfDay();

            $entity = TempleGalleryEntity::create(
                gallery_category_id: $dto->gallery_category_id,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                thumbnail: $dto->thumbnail,
                banner: $dto->banner,
                event_date: $eventDate,
                location: $dto->location,
                photographer: $dto->photographer,
                status: $dto->status,
                is_featured: $dto->is_featured,
                display_order: $displayOrder,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                version: 1,
            );

            $saved = $this->repository->create($entity);

            $photoPaths = $this->storeGalleryItems($saved->getId(), $dto->photos, 'image', 0, $dto->created_by);
            $videoPaths = $this->storeGalleryItems($saved->getId(), $dto->videos, 'video', 0, $dto->created_by);

            $firstPhotoPath = $photoPaths[0] ?? null;
            if ($firstPhotoPath !== null && (empty($dto->thumbnail) || empty($dto->banner))) {
                TempleGalleryModel::query()
                    ->where('id', $saved->getId())
                    ->update([
                        'thumbnail' => ! empty($dto->thumbnail) ? $dto->thumbnail : $firstPhotoPath,
                        'banner' => ! empty($dto->banner) ? $dto->banner : $firstPhotoPath,
                    ]);
            }

            $fresh = $this->repository->findById($saved->getId());
            Cache::forget(self::STATS_CACHE_KEY);

            $this->mediaHelper->dispatchSync(
                galleryId: $fresh->getId(),
                thumbnail: $fresh->getThumbnail(),
                banner: $fresh->getBanner(),
                content: $fresh->getContent(),
                photoPaths: $photoPaths,
                videoPaths: $videoPaths,
                actorId: $dto->created_by,
                title: $fresh->getTitle(),
            );

            return $fresh;
        });
    }

    public function update(int $id, TempleGalleryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($id, $dto): UpdateResult {
            $existing = $this->repository->findById($id);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            $existingThumbnail = $existing->getThumbnail();
            $existingBanner = $existing->getBanner();
            $thumbnail = $this->mediaHelper->determineMediaField($existingThumbnail, $dto->thumbnail, $dto->remove_thumbnail);
            $banner = $this->mediaHelper->determineMediaField($existingBanner, $dto->banner, $dto->remove_banner);

            $pathsToDeleteAfterCommit = $this->collectRemovedItemPaths($existing->getId(), $dto->removed_item_ids);

            $remainingPhotosCount = TempleGalleryItem::query()
                ->where('gallery_id', $existing->getId())
                ->where('media_type', 'image')
                ->count();
            $remainingVideosCount = TempleGalleryItem::query()
                ->where('gallery_id', $existing->getId())
                ->where('media_type', 'video')
                ->count();

            $this->validateItemLimits(
                $remainingPhotosCount + count($dto->photos),
                $remainingVideosCount + count($dto->videos),
            );

            if (! empty($dto->removed_item_ids)) {
                TempleGalleryItem::query()
                    ->where('gallery_id', $existing->getId())
                    ->whereIn('id', $dto->removed_item_ids)
                    ->delete();
            }

            $maxPhotoOrder = (int) TempleGalleryItem::query()
                ->where('gallery_id', $existing->getId())
                ->where('media_type', 'image')
                ->max('display_order');
            $maxVideoOrder = (int) TempleGalleryItem::query()
                ->where('gallery_id', $existing->getId())
                ->where('media_type', 'video')
                ->max('display_order');

            $this->storeGalleryItems($existing->getId(), $dto->photos, 'image', $maxPhotoOrder, $dto->updated_by);
            $this->storeGalleryItems($existing->getId(), $dto->videos, 'video', $maxVideoOrder, $dto->updated_by);

            $firstRemainingPhoto = TempleGalleryItem::query()
                ->where('gallery_id', $existing->getId())
                ->where('media_type', 'image')
                ->orderBy('display_order')
                ->orderBy('id')
                ->value('file_path');

            if ($thumbnail === null && is_string($firstRemainingPhoto) && $firstRemainingPhoto !== '') {
                $thumbnail = $firstRemainingPhoto;
            }
            if ($banner === null && is_string($firstRemainingPhoto) && $firstRemainingPhoto !== '') {
                $banner = $firstRemainingPhoto;
            }

            $eventDate = ! empty($dto->event_date)
                ? Carbon::parse($dto->event_date)
                : ($existing->getEventDate() ?? now()->startOfDay());

            $updatedEntity = TempleGalleryEntity::update(
                id: $existing->getId(),
                gallery_category_id: $dto->gallery_category_id,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                thumbnail: $thumbnail,
                banner: $banner,
                event_date: $eventDate,
                location: $dto->location,
                photographer: $dto->photographer,
                status: $dto->status,
                is_featured: $dto->is_featured,
                display_order: $dto->display_order > 0 ? $dto->display_order : $existing->getDisplayOrder(),
                updated_by: $dto->updated_by,
                version: $dto->version,
            );

            $saved = $this->repository->update($updatedEntity);
            Cache::forget(self::STATS_CACHE_KEY);

            $photoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $saved->getPhotos()));
            $videoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $saved->getVideos()));

            $this->mediaHelper->softDeleteRemovedMedia(
                candidatePaths: [
                    ...$pathsToDeleteAfterCommit,
                    $existingThumbnail !== $thumbnail ? $existingThumbnail : null,
                    $existingBanner !== $banner ? $existingBanner : null,
                ],
                stillActivePaths: [
                    $saved->getThumbnail(),
                    $saved->getBanner(),
                    ...$photoPaths,
                    ...$videoPaths,
                ],
                actorId: $dto->updated_by,
            );

            $this->mediaHelper->dispatchSync(
                galleryId: $saved->getId(),
                thumbnail: $saved->getThumbnail(),
                banner: $saved->getBanner(),
                content: $saved->getContent(),
                photoPaths: $photoPaths,
                videoPaths: $videoPaths,
                actorId: $dto->updated_by,
                title: $saved->getTitle(),
            );

            return new UpdateResult($saved, true);
        });
    }

    public function delete(int $id, ?int $actorId = null): bool
    {
        return DB::transaction(function () use ($id, $actorId): bool {
            $entity = $this->repository->findById($id);

            $photoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $entity->getPhotos()));
            $videoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $entity->getVideos()));
            $contentPaths = $this->mediaHelper->extractContentPaths($entity->getContent());

            $itemsQuery = TempleGalleryItem::query()->where('gallery_id', $id);
            if ($actorId !== null) {
                $itemsQuery->update(['updated_by' => $actorId]);
            }
            $itemsQuery->delete();

            $this->mediaHelper->softDeleteRemovedMedia(
                candidatePaths: [
                    $entity->getThumbnail(),
                    $entity->getBanner(),
                    ...$photoPaths,
                    ...$videoPaths,
                    ...$contentPaths,
                ],
                stillActivePaths: [],
                actorId: $actorId,
            );

            $deleted = $this->repository->delete($id);
            Cache::forget(self::STATS_CACHE_KEY);

            return $deleted;
        });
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
        return $this->repository->getItemsCount($galleryId);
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

    private function validateItemLimits(int $photoCount, int $videoCount): void
    {
        if ($photoCount > 50) {
            throw new BusinessException('Bộ sưu tập chỉ được phép lưu tối đa 50 hình ảnh.');
        }

        if ($videoCount > 2) {
            throw new BusinessException('Bộ sưu tập chỉ được phép lưu tối đa 2 video.');
        }
    }

    private function resolveSlugForUpdate(TempleGalleryEntity $existing, TempleGalleryDTO $dto): string
    {
        $modelInstance = TempleGalleryModel::query()->where('id', $existing->getId())->first()
            ?? new TempleGalleryModel;

        if (! empty($dto->slug) && $dto->slug !== $existing->getSlug()) {
            return generateSlug($modelInstance, $dto->slug);
        }

        if (! empty($dto->title) && $dto->title !== $existing->getTitle() && empty($dto->slug)) {
            return generateSlug($modelInstance, $dto->title);
        }

        return $existing->getSlug();
    }

    /**
     * @param  array<int, mixed>|null  $removedItemIds
     * @return list<string>
     */
    private function collectRemovedItemPaths(int $galleryId, ?array $removedItemIds): array
    {
        if (empty($removedItemIds)) {
            return [];
        }

        return TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->whereIn('id', $removedItemIds)
            ->pluck('file_path')
            ->filter(static fn (mixed $path): bool => is_string($path) && $path !== '')
            ->values()
            ->all();
    }

    /**
     * @param  array<int, mixed>  $files
     * @return list<string>
     */
    private function storeGalleryItems(
        int $galleryId,
        array $files,
        string $mediaType,
        int $startOrder,
        ?int $userId,
    ): array {
        $storedPaths = [];

        foreach ($files as $idx => $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $filePath = $this->mediaHelper->storeGalleryItemFile($file, $mediaType);
            $storedPaths[] = $filePath;

            TempleGalleryItem::query()->create([
                'gallery_id' => $galleryId,
                'media_type' => $mediaType,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'display_order' => $startOrder + $idx + 1,
                'is_active' => true,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }

        return $storedPaths;
    }

    private function hasChanges(TempleGalleryEntity $entity, TempleGalleryDTO $dto, string $slug): bool
    {
        $existingEventDate = $entity->getEventDate()?->format('Y-m-d');
        $dtoEventDate = ! empty($dto->event_date) ? Carbon::parse($dto->event_date)->format('Y-m-d') : null;

        return $entity->getGalleryCategoryId() !== $dto->gallery_category_id
            || $entity->getTitle() !== $dto->title
            || $entity->getSlug() !== $slug
            || $entity->getDescription() !== $dto->description
            || $entity->getContent() !== $dto->content
            || $existingEventDate !== $dtoEventDate
            || $entity->getLocation() !== $dto->location
            || $entity->getPhotographer() !== $dto->photographer
            || $entity->getStatus() !== $dto->status
            || $entity->getIsFeatured() !== $dto->is_featured
            || $entity->getDisplayOrder() !== ($dto->display_order > 0 ? $dto->display_order : $entity->getDisplayOrder())
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ! empty($dto->photos)
            || ! empty($dto->videos)
            || ! empty($dto->removed_item_ids);
    }
}
