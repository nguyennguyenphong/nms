<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleGallery;

use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use JsonSerializable;

class TempleGalleryViewModel implements JsonSerializable
{
    /**
     * @param  array<int, array<string, mixed>>  $photos
     * @param  array<int, array<string, mixed>>  $videos
     */
    public function __construct(
        public readonly int $id,
        public readonly int $gallery_category_id,
        public readonly ?string $category_name,
        public readonly ?string $category_url,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly ?string $event_date,
        public readonly ?string $event_date_formatted,
        public readonly ?string $location,
        public readonly ?string $photographer,
        public readonly string $status,
        public readonly bool $is_featured,
        public readonly int $display_order,
        public readonly int $view_count,
        public readonly int $like_count,
        public readonly int $share_count,
        public readonly int $version,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly string $created_at_formatted,
        public readonly string $updated_at_formatted,
        public readonly array $photos = [],
        public readonly array $videos = [],
    ) {}

    public static function fromEntity(TempleGalleryEntity $entity): self
    {
        $categoryId = $entity->getGalleryCategoryId();

        return new self(
            id: $entity->getId(),
            gallery_category_id: $categoryId,
            category_name: $entity->getCategoryName(),
            category_url: $categoryId > 0 ? route('admin.temple-gallery-category.detail', $categoryId) : null,
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            event_date: $entity->getEventDate()?->format('Y-m-d'),
            event_date_formatted: $entity->getEventDate()?->format('d/m/Y'),
            location: $entity->getLocation(),
            photographer: $entity->getPhotographer(),
            status: $entity->getStatus(),
            is_featured: $entity->getIsFeatured(),
            display_order: $entity->getDisplayOrder(),
            view_count: $entity->getViewCount(),
            like_count: $entity->getLikeCount(),
            share_count: $entity->getShareCount(),
            version: $entity->getVersion(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_at_formatted: $entity->getCreatedAt() ? formatDatetime($entity->getCreatedAt()) : '—',
            updated_at_formatted: $entity->getUpdatedAt() ? formatDatetime($entity->getUpdatedAt()) : '—',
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
            'gallery_category_id' => $this->gallery_category_id,
            'category_name' => $this->category_name,
            'category_url' => $this->category_url,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'event_date' => $this->event_date,
            'event_date_formatted' => $this->event_date_formatted,
            'location' => $this->location,
            'photographer' => $this->photographer,
            'status' => $this->status,
            'status_label' => PublicationStatus::tryFrom($this->status)?->label() ?? PublicationStatus::DRAFT->label(),
            'status_badge' => PublicationStatus::tryFrom($this->status)?->badge() ?? PublicationStatus::DRAFT->badge(),
            'is_featured' => $this->is_featured,
            'display_order' => $this->display_order,
            'view_count' => $this->view_count,
            'like_count' => $this->like_count,
            'share_count' => $this->share_count,
            'version' => $this->version,
            'created_name' => $this->created_name,
            'updated_name' => $this->updated_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => $this->created_at_formatted,
            'updated_at_formatted' => $this->updated_at_formatted,
            'photos' => $this->photos,
            'videos' => $this->videos,
            'detail_url' => route('admin.temple-gallery.detail', $this->id),
            'delete_confirmation_url' => route('admin.temple-gallery.confirmDelete', $this->id),
            'delete_url' => route('admin.temple-gallery.delete', $this->id),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
