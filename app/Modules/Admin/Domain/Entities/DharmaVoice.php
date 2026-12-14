<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use InvalidArgumentException;

/**
 * Domain entity representing a dharma voice item.
 */
class DharmaVoice extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private const MAX_TITLE_LENGTH = 500;

    private const MAX_SLUG_LENGTH = 255;

    private function __construct(
        int $id,
        private int $categoryId,
        private ?int $monasticId,
        private ?string $monasticName,
        private string $title,
        private ?string $slug,
        private ?string $description,
        private ?string $content,
        private string $type,
        private ?string $mediaUrl,
        private ?int $duration,
        private int $viewCount,
        private bool $isFeatured,
        private string $status,
        private ?string $thumbnail,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $categoryName = null,
        private ?string $monasticDisplayName = null,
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
        int $categoryId,
        string $title,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            categoryId: $categoryId,
            monasticId: self::parseNullableInt($options['monastic_id'] ?? null),
            monasticName: self::normalizeNullableString($options['monastic_name'] ?? null),
            title: trim($title),
            slug: self::normalizeNullableString($options['slug'] ?? null),
            description: self::normalizeNullableString($options['description'] ?? null),
            content: isset($options['content']) ? (string) $options['content'] : null,
            type: (string) ($options['type'] ?? 'video'),
            mediaUrl: self::normalizeNullableString($options['media_url'] ?? null),
            duration: self::parseNullableInt($options['duration'] ?? null),
            viewCount: (int) ($options['view_count'] ?? 0),
            isFeatured: (bool) ($options['is_featured'] ?? false),
            status: (string) ($options['status'] ?? 'published'),
            thumbnail: self::normalizeNullableString($options['thumbnail'] ?? null),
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
            categoryId: (int) ($attributes['category_id'] ?? 0),
            monasticId: self::parseNullableInt($attributes['monastic_id'] ?? null),
            monasticName: self::normalizeNullableString($attributes['monastic_name'] ?? null),
            title: (string) ($attributes['title'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            content: isset($attributes['content']) ? (string) $attributes['content'] : null,
            type: (string) ($attributes['type'] ?? 'video'),
            mediaUrl: isset($attributes['media_url']) ? (string) $attributes['media_url'] : null,
            duration: self::parseNullableInt($attributes['duration'] ?? null),
            viewCount: (int) ($attributes['view_count'] ?? 0),
            isFeatured: (bool) ($attributes['is_featured'] ?? false),
            status: (string) ($attributes['status'] ?? 'published'),
            thumbnail: isset($attributes['thumbnail']) ? (string) $attributes['thumbnail'] : null,
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            monasticDisplayName: isset($attributes['monastic_display_name']) ? (string) $attributes['monastic_display_name'] : null,
        );
    }

    /**
     * Apply updates to the dharma voice item while preserving identity and audit info.
     */
    public function applyUpdate(
        int $categoryId,
        ?int $monasticId,
        ?string $monasticName,
        string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        string $type,
        ?string $mediaUrl,
        ?int $duration,
        bool $isFeatured,
        string $status,
        ?string $thumbnail,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->categoryId = $categoryId;
        $this->monasticId = $monasticId;
        $this->monasticName = self::normalizeNullableString($monasticName);
        $this->title = trim($title);
        $this->slug = self::normalizeNullableString($slug);
        $this->description = self::normalizeNullableString($description);
        $this->content = $content;
        $this->type = $type;
        $this->mediaUrl = self::normalizeNullableString($mediaUrl);
        $this->duration = $duration;
        $this->isFeatured = $isFeatured;
        $this->status = $status;
        $this->thumbnail = self::normalizeNullableString($thumbnail);

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if ($this->categoryId <= 0) {
            throw new InvalidArgumentException('Dharma voice category must be valid.');
        }

        self::assertNotEmpty($this->title, 'Dharma voice title must not be empty.');
        self::assertMaxLength(
            $this->title,
            self::MAX_TITLE_LENGTH,
            sprintf('Dharma voice title must not exceed %d characters.', self::MAX_TITLE_LENGTH)
        );
        self::assertMaxLength(
            $this->slug,
            self::MAX_SLUG_LENGTH,
            sprintf('Dharma voice slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
        $this->validateVersion();
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getMonasticId(): ?int
    {
        return $this->monasticId;
    }

    public function getMonasticName(): ?string
    {
        return $this->monasticName;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): ?string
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

    public function getType(): string
    {
        return $this->type;
    }

    public function getMediaUrl(): ?string
    {
        return $this->mediaUrl;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function getIsFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }

    public function getMonasticDisplayName(): ?string
    {
        return $this->monasticDisplayName ?? $this->monasticName;
    }
}
