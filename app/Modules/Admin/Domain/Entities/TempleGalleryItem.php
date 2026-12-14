<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use InvalidArgumentException;

/**
 * Domain entity representing an item inside a temple gallery.
 */
class TempleGalleryItem extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    public const MEDIA_TYPE_IMAGE = 'image';

    public const MEDIA_TYPE_VIDEO = 'video';

    private const ALLOWED_MEDIA_TYPES = [
        self::MEDIA_TYPE_IMAGE,
        self::MEDIA_TYPE_VIDEO,
    ];

    private const MAX_TITLE_LENGTH = 255;

    private const MAX_SLUG_LENGTH = 255;

    private function __construct(
        int $id,
        private int $galleryId,
        private ?string $slug,
        private ?string $title,
        private ?string $description,
        private string $mediaType,
        private string $filePath,
        private ?int $fileSize,
        bool $isActive,
        private int $displayOrder,
        AuditMetadata $audit = new AuditMetadata,
    ) {
        $this->id = $id;
        $this->isActive = $isActive;
        $this->audit = $audit;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        int $galleryId,
        string $mediaType,
        string $filePath,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            galleryId: $galleryId,
            slug: self::normalizeNullableString($options['slug'] ?? null),
            title: self::normalizeNullableString($options['title'] ?? null),
            description: self::normalizeNullableString($options['description'] ?? null),
            mediaType: trim($mediaType),
            filePath: trim($filePath),
            fileSize: self::parseNullableInt($options['file_size'] ?? null),
            isActive: (bool) ($options['is_active'] ?? true),
            displayOrder: (int) ($options['display_order'] ?? 1),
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
            galleryId: (int) ($attributes['gallery_id'] ?? 0),
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            title: self::normalizeNullableString($attributes['title'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            mediaType: (string) ($attributes['media_type'] ?? self::MEDIA_TYPE_IMAGE),
            filePath: (string) ($attributes['file_path'] ?? ''),
            fileSize: self::parseNullableInt($attributes['file_size'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
        );
    }

    /**
     * Apply updates to the gallery item while preserving identity and audit info.
     */
    public function applyUpdate(
        int $galleryId,
        ?string $slug,
        ?string $title,
        ?string $description,
        string $mediaType,
        string $filePath,
        ?int $fileSize,
        bool $isActive,
        int $displayOrder,
        ?int $updatedBy = null,
    ): void {
        $this->galleryId = $galleryId;
        $this->slug = self::normalizeNullableString($slug);
        $this->title = self::normalizeNullableString($title);
        $this->description = self::normalizeNullableString($description);
        $this->mediaType = trim($mediaType);
        $this->filePath = trim($filePath);
        $this->fileSize = $fileSize;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;

        $this->refreshAudit($updatedBy);
        $this->validate();
    }

    public function isImage(): bool
    {
        return $this->mediaType === self::MEDIA_TYPE_IMAGE;
    }

    public function isVideo(): bool
    {
        return $this->mediaType === self::MEDIA_TYPE_VIDEO;
    }

    private function validate(): void
    {
        if ($this->galleryId <= 0) {
            throw new InvalidArgumentException('Gallery ID must be valid.');
        }

        if (! in_array($this->mediaType, self::ALLOWED_MEDIA_TYPES, true)) {
            throw new InvalidArgumentException(sprintf('Invalid gallery item media type: %s.', $this->mediaType));
        }

        self::assertNotEmpty($this->filePath, 'Gallery item file path must not be empty.');
        self::assertMaxLength(
            $this->title,
            self::MAX_TITLE_LENGTH,
            sprintf('Gallery item title must not exceed %d characters.', self::MAX_TITLE_LENGTH)
        );
        self::assertMaxLength(
            $this->slug,
            self::MAX_SLUG_LENGTH,
            sprintf('Gallery item slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );

        if ($this->fileSize !== null) {
            self::assertNonNegative($this->fileSize, 'Gallery item file size must not be negative.');
        }

        self::assertNonNegative($this->displayOrder, 'Display order must not be negative.');
    }

    public function getGalleryId(): int
    {
        return $this->galleryId;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getMediaType(): string
    {
        return $this->mediaType;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getFileSize(): ?int
    {
        return $this->fileSize;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }
}
