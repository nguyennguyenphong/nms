<?php

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleGalleryItem;
use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Support\MediaStorage;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TempleGalleryService
{
    public function __construct(
        protected TempleGalleryRepositoryInterface $repository
    ) {}

    public function getAll(bool $onlyPublished = false): array
    {
        return $this->repository->getAll($onlyPublished);
    }

    public function getByCode(string $code): TempleGalleryEntity
    {
        return $this->repository->findByCode($code);
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(TempleGalleryDTO $dto): TempleGalleryEntity
    {
        return DB::transaction(function () use ($dto) {
            if (count($dto->photos) > 50) {
                throw new BusinessException('Bộ sưu tập chỉ được tải lên tối đa 50 hình ảnh.');
            }
            if (count($dto->videos) > 2) {
                throw new BusinessException('Bộ sưu tập chỉ được tải lên tối đa 2 video.');
            }

            $displayOrder = $dto->display_order > 0
                ? $dto->display_order
                : ($this->repository->getMaxDisplayOrder() + 1);

            $slug = ! empty($dto->slug)
                ? generate_unique_slug(new TempleGalleryModel, $dto->slug)
                : generate_unique_slug(new TempleGalleryModel, $dto->title);

            $eventDate = ! empty($dto->event_date) ? Carbon::parse($dto->event_date) : null;

            $entity = TempleGalleryEntity::create(
                code: $dto->code,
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
                version: 1
            );

            $savedEntity = $this->repository->create($entity);

            // Save photos
            foreach ($dto->photos as $idx => $photoFile) {
                if ($photoFile && $photoFile->isValid()) {
                    $path = MediaStorage::store($photoFile, 'temple-gallery/photos');
                    TempleGalleryItem::create([
                        'gallery_id' => $savedEntity->getId(),
                        'media_type' => 'image',
                        'file_path' => 'storage/'.$path,
                        'file_size' => $photoFile->getSize(),
                        'title' => pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME),
                        'display_order' => $idx + 1,
                        'is_active' => true,
                        'created_by' => $dto->created_by,
                        'updated_by' => $dto->updated_by,
                    ]);
                }
            }

            // Save videos
            foreach ($dto->videos as $idx => $videoFile) {
                if ($videoFile && $videoFile->isValid()) {
                    $path = $videoFile->store('temple-gallery/videos', 'public');
                    TempleGalleryItem::create([
                        'gallery_id' => $savedEntity->getId(),
                        'media_type' => 'video',
                        'file_path' => 'storage/'.$path,
                        'file_size' => $videoFile->getSize(),
                        'title' => pathinfo($videoFile->getClientOriginalName(), PATHINFO_FILENAME),
                        'display_order' => $idx + 1,
                        'is_active' => true,
                        'created_by' => $dto->created_by,
                        'updated_by' => $dto->updated_by,
                    ]);
                }
            }

            return $this->repository->findByCode($savedEntity->getCode());
        });
    }

    public function update(string $code, TempleGalleryDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($code, $dto) {
            $existing = $this->repository->findByCode($code);

            $slug = $existing->getSlug();
            if (! empty($dto->slug) && $dto->slug !== $existing->getSlug()) {
                $slug = generate_unique_slug(new TempleGalleryModel, $dto->slug, $existing->getId());
            } elseif (! empty($dto->title) && $dto->title !== $existing->getTitle() && empty($dto->slug)) {
                $slug = generate_unique_slug(new TempleGalleryModel, $dto->title, $existing->getId());
            }

            if (! $this->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            // Handle thumbnail cleanup/replacement
            $thumbnail = $existing->getThumbnail();
            if ($dto->remove_thumbnail) {
                if ($thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = null;
            } elseif ($dto->thumbnail !== null) {
                if ($thumbnail && $thumbnail !== $dto->thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = $dto->thumbnail;
            }

            // Handle banner cleanup/replacement
            $banner = $existing->getBanner();
            if ($dto->remove_banner) {
                if ($banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = null;
            } elseif ($dto->banner !== null) {
                if ($banner && $banner !== $dto->banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = $dto->banner;
            }

            // Handle removal of deleted photos / videos
            if (! empty($dto->removed_item_ids)) {
                $itemsToRemove = TempleGalleryItem::where('gallery_id', $existing->getId())
                    ->whereIn('id', $dto->removed_item_ids)
                    ->get();
                foreach ($itemsToRemove as $item) {
                    $cleanPath = ltrim(str_replace('storage/', '', $item->file_path), '/');
                    Storage::disk('public')->delete($cleanPath);
                    $item->delete();
                }
            }

            // Validate media counts
            $remainingPhotosCount = TempleGalleryItem::where('gallery_id', $existing->getId())
                ->where('media_type', 'image')
                ->count();
            $remainingVideosCount = TempleGalleryItem::where('gallery_id', $existing->getId())
                ->where('media_type', 'video')
                ->count();

            $newPhotosCount = count($dto->photos);
            $newVideosCount = count($dto->videos);

            if (($remainingPhotosCount + $newPhotosCount) > 50) {
                throw new BusinessException('Tổng số hình ảnh của bộ sưu tập không được vượt quá 50 (Hiện có: '.$remainingPhotosCount.', thêm mới: '.$newPhotosCount.').');
            }
            if (($remainingVideosCount + $newVideosCount) > 2) {
                throw new BusinessException('Tổng số video của bộ sưu tập không được vượt quá 2 (Hiện có: '.$remainingVideosCount.', thêm mới: '.$newVideosCount.').');
            }

            // Save new photos
            $maxPhotoOrder = TempleGalleryItem::where('gallery_id', $existing->getId())
                ->where('media_type', 'image')
                ->max('display_order') ?? 0;
            foreach ($dto->photos as $idx => $photoFile) {
                if ($photoFile && $photoFile->isValid()) {
                    $path = MediaStorage::store($photoFile, 'temple-gallery/photos');
                    TempleGalleryItem::create([
                        'gallery_id' => $existing->getId(),
                        'media_type' => 'image',
                        'file_path' => 'storage/'.$path,
                        'file_size' => $photoFile->getSize(),
                        'title' => pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME),
                        'display_order' => $maxPhotoOrder + $idx + 1,
                        'is_active' => true,
                        'created_by' => $dto->updated_by,
                        'updated_by' => $dto->updated_by,
                    ]);
                }
            }

            // Save new videos
            $maxVideoOrder = TempleGalleryItem::where('gallery_id', $existing->getId())
                ->where('media_type', 'video')
                ->max('display_order') ?? 0;
            foreach ($dto->videos as $idx => $videoFile) {
                if ($videoFile && $videoFile->isValid()) {
                    $path = $videoFile->store('temple-gallery/videos', 'public');
                    TempleGalleryItem::create([
                        'gallery_id' => $existing->getId(),
                        'media_type' => 'video',
                        'file_path' => 'storage/'.$path,
                        'file_size' => $videoFile->getSize(),
                        'title' => pathinfo($videoFile->getClientOriginalName(), PATHINFO_FILENAME),
                        'display_order' => $maxVideoOrder + $idx + 1,
                        'is_active' => true,
                        'created_by' => $dto->updated_by,
                        'updated_by' => $dto->updated_by,
                    ]);
                }
            }

            $eventDate = ! empty($dto->event_date) ? Carbon::parse($dto->event_date) : null;

            $entity = TempleGalleryEntity::update(
                id: $existing->getId(),
                code: $dto->code,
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
                display_order: $dto->display_order,
                view_count: $existing->getViewCount(),
                like_count: $existing->getLikeCount(),
                share_count: $existing->getShareCount(),
                version: $dto->version,
                updated_by: $dto->updated_by
            );

            $this->repository->update($entity);
            $reloaded = $this->repository->findByCode($code);

            return new UpdateResult($reloaded, true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            return $this->repository->delete($code);
        });
    }

    public function getTotalGalleries(): int
    {
        return $this->repository->getTotalGalleries();
    }

    public function getPublishedGalleriesCount(): int
    {
        return $this->repository->getPublishedGalleriesCount();
    }

    public function getDraftGalleriesCount(): int
    {
        return $this->repository->getDraftGalleriesCount();
    }

    public function getFeaturedGalleriesCount(): int
    {
        return $this->repository->getFeaturedGalleriesCount();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getItemsCount(int $galleryId): int
    {
        return $this->repository->getItemsCount($galleryId);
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
            || $entity->getDisplayOrder() !== $dto->display_order
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ! empty($dto->photos)
            || ! empty($dto->videos)
            || ! empty($dto->removed_item_ids);
    }
}
