<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

/**
 * Domain entity representing a temple photo gallery album.
 */
class TempleGallery
{
    private int $id;

    private int $gallery_category_id;

    private ?string $category_name;

    private string $title;

    private string $slug;

    private ?string $description;

    private ?string $content;

    private ?string $thumbnail;

    private ?string $banner;

    private ?Carbon $event_date;

    private ?string $location;

    private ?string $photographer;

    private string $status;

    private bool $is_featured;

    private int $display_order;

    private int $view_count;

    private int $like_count;

    private int $share_count;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private array $photos = [];

    private array $videos = [];

    public function __construct(
        int $id,
        int $gallery_category_id,
        string $title,
        string $slug,
        ?string $description = null,
        ?string $content = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?Carbon $event_date = null,
        ?string $location = null,
        ?string $photographer = null,
        string $status = 'published',
        bool $is_featured = false,
        int $display_order = 1,
        int $view_count = 0,
        int $like_count = 0,
        int $share_count = 0,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $category_name = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        array $photos = [],
        array $videos = []
    ) {
        $this->id = $id;
        $this->gallery_category_id = $gallery_category_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->event_date = $event_date;
        $this->location = $location;
        $this->photographer = $photographer;
        $this->status = $status;
        $this->is_featured = $is_featured;
        $this->display_order = $display_order;
        $this->view_count = $view_count;
        $this->like_count = $like_count;
        $this->share_count = $share_count;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->category_name = $category_name;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->photos = $photos;
        $this->videos = $videos;
    }

    public static function create(
        int $gallery_category_id,
        string $title,
        ?string $slug,
        ?string $description = null,
        ?string $content = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?Carbon $event_date = null,
        ?string $location = null,
        ?string $photographer = null,
        string $status = 'published',
        bool $is_featured = false,
        int $display_order = 1,
        ?int $created_by = null,
        ?int $updated_by = null,
        int $version = 1
    ): self {
        return new self(
            id: 0,
            gallery_category_id: $gallery_category_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            thumbnail: $thumbnail,
            banner: $banner,
            event_date: $event_date,
            location: $location,
            photographer: $photographer,
            status: $status,
            is_featured: $is_featured,
            display_order: $display_order,
            view_count: 0,
            like_count: 0,
            share_count: 0,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    public static function update(
        int $id,
        int $gallery_category_id,
        string $title,
        ?string $slug,
        ?string $description = null,
        ?string $content = null,
        ?string $thumbnail = null,
        ?string $banner = null,
        ?Carbon $event_date = null,
        ?string $location = null,
        ?string $photographer = null,
        string $status = 'published',
        bool $is_featured = false,
        int $display_order = 1,
        int $view_count = 0,
        int $like_count = 0,
        int $share_count = 0,
        int $version = 1,
        ?int $updated_by = null
    ): self {
        return new self(
            id: $id,
            gallery_category_id: $gallery_category_id,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            thumbnail: $thumbnail,
            banner: $banner,
            event_date: $event_date,
            location: $location,
            photographer: $photographer,
            status: $status,
            is_featured: $is_featured,
            display_order: $display_order,
            view_count: $view_count,
            like_count: $like_count,
            share_count: $share_count,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getGalleryCategoryId(): int
    {
        return $this->gallery_category_id;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function getEventDate(): ?Carbon
    {
        return $this->event_date;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getPhotographer(): ?string
    {
        return $this->photographer;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getIsFeatured(): bool
    {
        return $this->is_featured;
    }

    public function getDisplayOrder(): int
    {
        return $this->display_order;
    }

    public function getViewCount(): int
    {
        return $this->view_count;
    }

    public function getLikeCount(): int
    {
        return $this->like_count;
    }

    public function getShareCount(): int
    {
        return $this->share_count;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getPhotos(): array
    {
        return $this->photos;
    }

    public function getVideos(): array
    {
        return $this->videos;
    }

    public function getPhotosCount(): int
    {
        return count($this->photos);
    }

    public function getVideosCount(): int
    {
        return count($this->videos);
    }
}
