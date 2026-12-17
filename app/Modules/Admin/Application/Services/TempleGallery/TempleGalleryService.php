<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleGalleryService extends BaseService
{
    public const STATS_CACHE_KEY = TempleGalleryStatsService::STATS_CACHE_KEY;

    public function __construct(
        protected TempleGalleryRepositoryInterface $repository,
        protected TempleGalleryMediaHelper $mediaHelper,
        protected ?TempleGalleryStatsService $statsService = null,
    ) {
        $this->statsService ??= new TempleGalleryStatsService($this->repository);
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, featured: int}
     */
    public function getStats(): array
    {
        return $this->statsService->getStats();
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

    public function getItemsCount(int $galleryId): int
    {
        return $this->repository->getItemsCount($galleryId);
    }

    /**
     * @return array{total: int, published: int, draft: int, featured: int, deleted: int}
     */
    public function getMetrics(): array
    {
        return $this->statsService->getMetrics();
    }

    public function create(TempleGalleryDTO $dto): TempleGalleryEntity
    {
        return $this->transaction(function () use ($dto): TempleGalleryEntity {
            $this->validateItemLimits(count($dto->photos), count($dto->videos));

            $displayOrder = $dto->displayOrder > 0
                ? $dto->displayOrder
                : ($this->repository->getMaxDisplayOrder() + 1);

            $slug = ! empty($dto->slug)
                ? generateSlug(new TempleGalleryModel, $dto->slug)
                : generateSlug(new TempleGalleryModel, $dto->title);

            $eventDate = ! empty($dto->eventDate) ? Carbon::parse($dto->eventDate) : now()->startOfDay();

            $entity = TempleGalleryEntity::create(
                galleryCategoryId: (int) $dto->galleryCategoryId,
                title: (string) $dto->title,
                options: [
                    'slug' => $slug,
                    'description' => $dto->description,
                    'content' => $dto->content,
                    'thumbnail' => $dto->thumbnail,
                    'banner' => $dto->banner,
                    'event_date' => $eventDate,
                    'location' => $dto->location,
                    'photographer' => $dto->photographer,
                    'status' => $dto->status,
                    'is_featured' => $dto->isFeatured,
                    'display_order' => $displayOrder,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                    'version' => 1,
                ],
            );

            $saved = $this->repository->create($entity);
            $photoPaths = $this->storeGalleryItems($saved->getId(), $dto->photos, 'image', 0, $dto->createdBy);
            $videoPaths = $this->storeGalleryItems($saved->getId(), $dto->videos, 'video', 0, $dto->createdBy);

            $this->applyDefaultMediaIfMissing($saved->getId(), $dto, $photoPaths);

            $fresh = $this->repository->findById($saved->getId());
            $this->statsService->forgetStats();

            $this->mediaHelper->dispatchSync(
                galleryId: $fresh->getId(),
                media: [
                    'thumbnail' => $fresh->getThumbnail(),
                    'banner' => $fresh->getBanner(),
                    'content' => $fresh->getContent(),
                    'photos' => $photoPaths,
                    'videos' => $videoPaths,
                ],
                actorId: $dto->createdBy,
                title: $fresh->getTitle(),
            );

            return $fresh;
        });
    }

    public function update(int $id, TempleGalleryDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($id, $dto): UpdateResult {
            $existing = $this->repository->findById($id);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            $existingThumbnail = $existing->getThumbnail();
            $existingBanner = $existing->getBanner();
            $thumbnail = $this->mediaHelper->determineMediaField($existingThumbnail, $dto->thumbnail, $dto->removeThumbnail);
            $banner = $this->mediaHelper->determineMediaField($existingBanner, $dto->banner, $dto->removeBanner);
            $pathsToDeleteAfterCommit = $this->collectRemovedItemPaths($existing->getId(), $dto->removedItemIds);

            $this->syncGalleryItems($existing->getId(), $dto);

            $firstRemainingPhoto = $this->resolveFirstRemainingPhoto($existing->getId());
            if ($thumbnail === null && $firstRemainingPhoto !== null) {
                $thumbnail = $firstRemainingPhoto;
            }
            if ($banner === null && $firstRemainingPhoto !== null) {
                $banner = $firstRemainingPhoto;
            }

            $eventDate = ! empty($dto->eventDate)
                ? Carbon::parse($dto->eventDate)
                : ($existing->getEventDate() ?? now()->startOfDay());

            $existing->applyUpdate(
                galleryCategoryId: (int) $dto->galleryCategoryId,
                title: (string) $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                thumbnail: $thumbnail,
                banner: $banner,
                eventDate: $eventDate,
                location: $dto->location,
                photographer: $dto->photographer,
                status: (string) $dto->status,
                isFeatured: (bool) $dto->isFeatured,
                displayOrder: $dto->displayOrder > 0 ? $dto->displayOrder : $existing->getDisplayOrder(),
                updatedBy: $dto->updatedBy,
                version: $dto->version,
            );

            $saved = $this->repository->update($existing);
            $this->statsService->forgetStats();

            $this->finalizeMediaSync(
                saved: $saved,
                dto: $dto,
                pathsToDeleteAfterCommit: $pathsToDeleteAfterCommit,
                existingThumbnail: $existingThumbnail,
                existingBanner: $existingBanner,
            );

            return new UpdateResult($saved, true);
        });
    }

    public function delete(int $id, ?int $actorId = null): bool
    {
        return $this->transaction(function () use ($id, $actorId): bool {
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
            $this->statsService->forgetStats();

            return $deleted;
        });
    }

    /**
     * @param  list<string>  $photoPaths
     */
    private function applyDefaultMediaIfMissing(int $galleryId, TempleGalleryDTO $dto, array $photoPaths): void
    {
        $firstPhotoPath = $photoPaths[0] ?? null;

        if ($firstPhotoPath === null || (! empty($dto->thumbnail) && ! empty($dto->banner))) {
            return;
        }

        TempleGalleryModel::query()
            ->where('id', $galleryId)
            ->update([
                'thumbnail' => ! empty($dto->thumbnail) ? $dto->thumbnail : $firstPhotoPath,
                'banner' => ! empty($dto->banner) ? $dto->banner : $firstPhotoPath,
            ]);
    }

    private function syncGalleryItems(int $galleryId, TempleGalleryDTO $dto): void
    {
        $remainingPhotosCount = TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->where('media_type', 'image')
            ->when(! empty($dto->removedItemIds), fn ($q) => $q->whereNotIn('id', $dto->removedItemIds))
            ->count();

        $remainingVideosCount = TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->where('media_type', 'video')
            ->when(! empty($dto->removedItemIds), fn ($q) => $q->whereNotIn('id', $dto->removedItemIds))
            ->count();

        $this->validateItemLimits(
            $remainingPhotosCount + count($dto->photos),
            $remainingVideosCount + count($dto->videos),
        );

        if (! empty($dto->removedItemIds)) {
            TempleGalleryItem::query()
                ->where('gallery_id', $galleryId)
                ->whereIn('id', $dto->removedItemIds)
                ->delete();
        }

        $maxPhotoOrder = (int) TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->where('media_type', 'image')
            ->max('display_order');

        $maxVideoOrder = (int) TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->where('media_type', 'video')
            ->max('display_order');

        $this->storeGalleryItems($galleryId, $dto->photos, 'image', $maxPhotoOrder, $dto->updatedBy);
        $this->storeGalleryItems($galleryId, $dto->videos, 'video', $maxVideoOrder, $dto->updatedBy);
    }

    private function resolveFirstRemainingPhoto(int $galleryId): ?string
    {
        $firstPhoto = TempleGalleryItem::query()
            ->where('gallery_id', $galleryId)
            ->where('media_type', 'image')
            ->orderBy('display_order')
            ->orderBy('id')
            ->value('file_path');

        return is_string($firstPhoto) && $firstPhoto !== '' ? $firstPhoto : null;
    }

    /**
     * @param  list<string>  $pathsToDeleteAfterCommit
     */
    private function finalizeMediaSync(
        TempleGalleryEntity $saved,
        TempleGalleryDTO $dto,
        array $pathsToDeleteAfterCommit,
        ?string $existingThumbnail,
        ?string $existingBanner,
    ): void {
        $photoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $saved->getPhotos()));
        $videoPaths = array_values(array_map(static fn (array $item): string => (string) $item['file_path'], $saved->getVideos()));

        $this->mediaHelper->softDeleteRemovedMedia(
            candidatePaths: [
                ...$pathsToDeleteAfterCommit,
                $existingThumbnail !== $saved->getThumbnail() ? $existingThumbnail : null,
                $existingBanner !== $saved->getBanner() ? $existingBanner : null,
            ],
            stillActivePaths: [
                $saved->getThumbnail(),
                $saved->getBanner(),
                ...$photoPaths,
                ...$videoPaths,
            ],
            actorId: $dto->updatedBy,
        );

        $this->mediaHelper->dispatchSync(
            galleryId: $saved->getId(),
            media: [
                'thumbnail' => $saved->getThumbnail(),
                'banner' => $saved->getBanner(),
                'content' => $saved->getContent(),
                'photos' => $photoPaths,
                'videos' => $videoPaths,
            ],
            actorId: $dto->updatedBy,
            title: $saved->getTitle(),
        );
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
        $dtoEventDate = ! empty($dto->eventDate) ? Carbon::parse($dto->eventDate)->format('Y-m-d') : null;

        return $entity->getGalleryCategoryId() !== $dto->galleryCategoryId
            || $entity->getTitle() !== $dto->title
            || $entity->getSlug() !== $slug
            || $entity->getDescription() !== $dto->description
            || $entity->getContent() !== $dto->content
            || $existingEventDate !== $dtoEventDate
            || $entity->getLocation() !== $dto->location
            || $entity->getPhotographer() !== $dto->photographer
            || $entity->getStatus() !== $dto->status
            || $entity->getIsFeatured() !== $dto->isFeatured
            || $entity->getDisplayOrder() !== ($dto->displayOrder > 0 ? $dto->displayOrder : $entity->getDisplayOrder())
            || ($dto->removeThumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->removeBanner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ! empty($dto->photos)
            || ! empty($dto->videos)
            || ! empty($dto->removedItemIds);
    }
}
