<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain entity representing a temple photo gallery album.
 */
class TempleGallery extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    /**
     * @param  list<array<string, mixed>>  $photos
     * @param  list<array<string, mixed>>  $videos
     */
    private function __construct(
        int $id,
        private int $galleryCategoryId,
        private string $title,
        private string $slug,
        private ?string $description = null,
        private ?string $content = null,
        private ?string $thumbnail = null,
        private ?string $banner = null,
        private ?Carbon $eventDate = null,
        private ?string $location = null,
        private ?string $photographer = null,
        private string $status = 'published',
        private bool $isFeatured = false,
        private int $displayOrder = 1,
        private int $viewCount = 0,
        private int $likeCount = 0,
        private int $shareCount = 0,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $categoryName = null,
        private ?string $createdName = null,
        private ?string $updatedName = null,
        private array $photos = [],
        private array $videos = [],
    ) {
        $this->id = $id;
        $this->version = $version;
        $this->audit = $audit;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        int $galleryCategoryId,
        string $title,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            galleryCategoryId: $galleryCategoryId,
            title: trim($title),
            slug: trim((string) ($options['slug'] ?? '')),
            description: self::normalizeNullableString($options['description'] ?? null),
            content: isset($options['content']) ? (string) $options['content'] : null,
            thumbnail: self::normalizeNullableString($options['thumbnail'] ?? null),
            banner: self::normalizeNullableString($options['banner'] ?? null),
            eventDate: self::parseNullableCarbon($options['event_date'] ?? null),
            location: self::normalizeNullableString($options['location'] ?? null),
            photographer: self::normalizeNullableString($options['photographer'] ?? null),
            status: (string) ($options['status'] ?? 'published'),
            isFeatured: (bool) ($options['is_featured'] ?? false),
            displayOrder: (int) ($options['display_order'] ?? 1),
            viewCount: 0,
            likeCount: 0,
            shareCount: 0,
            version: (int) ($options['version'] ?? 1),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            galleryCategoryId: (int) ($attributes['gallery_category_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            thumbnail: self::normalizeNullableString($attributes['thumbnail'] ?? null),
            banner: self::normalizeNullableString($attributes['banner'] ?? null),
            eventDate: self::parseNullableCarbon($attributes['event_date'] ?? null),
            location: self::normalizeNullableString($attributes['location'] ?? null),
            photographer: self::normalizeNullableString($attributes['photographer'] ?? null),
            status: (string) ($attributes['status'] ?? 'published'),
            isFeatured: (bool) ($attributes['is_featured'] ?? false),
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            viewCount: (int) ($attributes['view_count'] ?? 0),
            likeCount: (int) ($attributes['like_count'] ?? 0),
            shareCount: (int) ($attributes['share_count'] ?? 0),
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            photos: is_array($attributes['photos'] ?? null) ? $attributes['photos'] : [],
            videos: is_array($attributes['videos'] ?? null) ? $attributes['videos'] : [],
        );
    }

    /**
     * Apply updates to the gallery while preserving identity and audit info.
     */
    public function applyUpdate(
        int $galleryCategoryId,
        string $title,
        string $slug,
        ?string $description,
        ?string $content,
        ?string $thumbnail,
        ?string $banner,
        ?Carbon $eventDate,
        ?string $location,
        ?string $photographer,
        string $status,
        bool $isFeatured,
        int $displayOrder,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->galleryCategoryId = $galleryCategoryId;
        $this->title = trim($title);
        $this->slug = trim($slug);
        $this->description = self::normalizeNullableString($description);
        $this->content = $content;
        $this->thumbnail = self::normalizeNullableString($thumbnail);
        $this->banner = self::normalizeNullableString($banner);
        $this->eventDate = $eventDate;
        $this->location = self::normalizeNullableString($location);
        $this->photographer = self::normalizeNullableString($photographer);
        $this->status = $status;
        $this->isFeatured = $isFeatured;
        $this->displayOrder = $displayOrder;

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if ($this->galleryCategoryId <= 0) {
            throw new InvalidArgumentException('Temple gallery category must be valid.');
        }

        self::assertNotEmpty($this->title, 'Temple gallery title must not be empty.');
        $this->validateVersion();
    }

    public function getGalleryCategoryId(): int
    {
        return $this->galleryCategoryId;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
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
        return $this->eventDate;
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
        return $this->isFeatured;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function getLikeCount(): int
    {
        return $this->likeCount;
    }

    public function getShareCount(): int
    {
        return $this->shareCount;
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPhotos(): array
    {
        return $this->photos;
    }

    /**
     * @return list<array<string, mixed>>
     */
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
