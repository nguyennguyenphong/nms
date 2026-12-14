<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleGallery;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleGalleryViewModel extends BaseViewModel
{
    /**
     * @param  array<int, mixed>  $photos
     * @param  array<int, mixed>  $videos
     */
    public function __construct(
        public readonly int $id,
        public readonly int $galleryCategoryId,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $eventDate,
        public readonly ?string $location,
        public readonly ?string $photographer,
        public readonly string $status,
        public readonly bool $isFeatured,
        public readonly int $displayOrder,
        public readonly int $viewCount,
        public readonly int $likeCount,
        public readonly int $shareCount,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly int $version = 1,
        public readonly ?string $deletedAt = null,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?string $createdName = null,
        public readonly ?string $updatedName = null,
        public readonly ?string $categoryName = null,
        public readonly ?int $categoryId = null,
        public readonly array $photos = [],
        public readonly array $videos = [],
    ) {}

    public static function fromEntity(TempleGalleryEntity $entity): self
    {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            galleryCategoryId: $entity->getGalleryCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            eventDate: $entity->getEventDate()?->format('d-m-Y'),
            location: $entity->getLocation(),
            photographer: $entity->getPhotographer(),
            status: $entity->getStatus(),
            isFeatured: $entity->getIsFeatured(),
            displayOrder: $entity->getDisplayOrder(),
            viewCount: $entity->getViewCount(),
            likeCount: $entity->getLikeCount(),
            shareCount: $entity->getShareCount(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            version: $entity->getVersion(),
            deletedAt: $audit->getDeletedAt()?->toDateTimeString(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            categoryName: $entity->getCategoryName(),
            categoryId: $entity->getGalleryCategoryId(),
            photos: $entity->getPhotos(),
            videos: $entity->getVideos(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'gallery_category_id' => $this->galleryCategoryId,
            'category_name' => $this->categoryName ?? '—',
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'event_date' => $this->eventDate,
            'location' => $this->location,
            'photographer' => $this->photographer,
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'published' => 'Đã xuất bản',
                'draft' => 'Bản nháp',
                'archived' => 'Lưu trữ',
                default => 'Không xác định',
            },
            'status_badge' => match ($this->status) {
                'published' => 'badge-soft-success',
                'draft' => 'badge-soft-warning',
                'archived' => 'badge-soft-secondary',
                default => 'badge-soft-secondary',
            },
            'is_featured' => $this->isFeatured,
            'display_order' => $this->displayOrder,
            'view_count' => $this->viewCount,
            'like_count' => $this->likeCount,
            'share_count' => $this->shareCount,
            'version' => $this->version,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'photos' => $this->photos,
            'videos' => $this->videos,
            'photos_count' => count($this->photos),
            'videos_count' => count($this->videos),
        ];
    }
}
