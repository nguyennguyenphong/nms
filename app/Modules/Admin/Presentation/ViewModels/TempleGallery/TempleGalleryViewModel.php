<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleGallery;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use JsonSerializable;

class TempleGalleryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly int $gallery_category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $event_date,
        public readonly ?string $location,
        public readonly ?string $photographer,
        public readonly string $status,
        public readonly int $is_featured,
        public readonly int $display_order,
        public readonly int $view_count,
        public readonly int $like_count,
        public readonly int $share_count,
        public readonly int $version = 1,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null,
        public readonly ?string $category_name = null,
        public readonly ?string $category_code = null,
        public readonly array $photos = [],
        public readonly array $videos = []
    ) {}

    public static function fromEntity(TempleGalleryEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            gallery_category_id: $entity->getGalleryCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            event_date: $entity->getEventDate()?->format('Y-m-d'),
            location: $entity->getLocation(),
            photographer: $entity->getPhotographer(),
            status: $entity->getStatus(),
            is_featured: $entity->getIsFeatured(),
            display_order: $entity->getDisplayOrder(),
            view_count: $entity->getViewCount(),
            like_count: $entity->getLikeCount(),
            share_count: $entity->getShareCount(),
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            category_name: $entity->getCategoryName(),
            category_code: $entity->getCategoryCode(),
            photos: $entity->getPhotos(),
            videos: $entity->getVideos()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'gallery_category_id' => $this->gallery_category_id,
            'category_name' => $this->category_name ?? '—',
            'category_code' => $this->category_code,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'event_date' => $this->event_date,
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
            'is_featured' => $this->is_featured,
            'display_order' => $this->display_order,
            'view_count' => $this->view_count,
            'like_count' => $this->like_count,
            'share_count' => $this->share_count,
            'version' => $this->version,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name,
            'created_code' => $this->created_code,
            'updated_name' => $this->updated_name,
            'updated_code' => $this->updated_code,
            'photos' => $this->photos,
            'videos' => $this->videos,
            'photos_count' => count($this->photos),
            'videos_count' => count($this->videos),
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
