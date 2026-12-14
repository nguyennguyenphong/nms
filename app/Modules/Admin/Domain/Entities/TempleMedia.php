<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple media file.
 */
class TempleMedia extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $folderId;

    private string $disk;

    private string $path;

    private string $url;

    private ?string $thumbnailUrl;

    private string $fileName;

    private string $originalName;

    private string $mimeType;

    private string $extension;

    private int $size;

    private ?int $width;

    private ?int $height;

    private ?int $duration;

    private ?string $altText;

    private ?string $title;

    private ?string $caption;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $conversions;

    private bool $isPublic;

    private bool $isOptimized;

    private ?string $createdName;

    private ?string $updatedName;

    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public function __construct(
        int $id,
        ?int $folderId,
        string $disk,
        string $path,
        string $url,
        ?string $thumbnailUrl,
        string $fileName,
        string $originalName,
        string $mimeType,
        string $extension,
        int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $altText,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        bool $isPublic,
        bool $isOptimized,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->folderId = $folderId;
        $this->disk = $disk;
        $this->path = $path;
        $this->url = $url;
        $this->thumbnailUrl = $thumbnailUrl;
        $this->fileName = $fileName;
        $this->originalName = $originalName;
        $this->mimeType = $mimeType;
        $this->extension = $extension;
        $this->size = $size;
        $this->width = $width;
        $this->height = $height;
        $this->duration = $duration;
        $this->altText = $altText;
        $this->title = $title;
        $this->caption = $caption;
        $this->conversions = $conversions;
        $this->isPublic = $isPublic;
        $this->isOptimized = $isOptimized;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public static function create(
        ?int $folderId,
        ?string $disk,
        ?string $path,
        ?string $url,
        ?string $thumbnailUrl,
        ?string $fileName,
        ?string $originalName,
        ?string $mimeType,
        ?string $extension,
        ?int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $altText,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        ?bool $isPublic,
        ?bool $isOptimized,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $folderId,
            (string) ($disk ?? ''),
            (string) ($path ?? ''),
            (string) ($url ?? ''),
            $thumbnailUrl,
            (string) ($fileName ?? ''),
            (string) ($originalName ?? ''),
            (string) ($mimeType ?? ''),
            (string) ($extension ?? ''),
            (int) ($size ?? 0),
            $width,
            $height,
            $duration,
            $altText,
            $title,
            $caption,
            $conversions,
            (bool) ($isPublic ?? true),
            (bool) ($isOptimized ?? false),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public static function update(
        int $id,
        ?int $folderId,
        ?string $disk,
        ?string $path,
        ?string $url,
        ?string $thumbnailUrl,
        ?string $fileName,
        ?string $originalName,
        ?string $mimeType,
        ?string $extension,
        ?int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $altText,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        ?bool $isPublic,
        ?bool $isOptimized,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $folderId,
            (string) ($disk ?? ''),
            (string) ($path ?? ''),
            (string) ($url ?? ''),
            $thumbnailUrl,
            (string) ($fileName ?? ''),
            (string) ($originalName ?? ''),
            (string) ($mimeType ?? ''),
            (string) ($extension ?? ''),
            (int) ($size ?? 0),
            $width,
            $height,
            $duration,
            $altText,
            $title,
            $caption,
            $conversions,
            (bool) ($isPublic ?? true),
            (bool) ($isOptimized ?? false),
            null,
            null,
            null,
            null,
            $updatedBy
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
            folderId: self::parseNullableInt($attributes['folder_id'] ?? null),
            disk: (string) ($attributes['disk'] ?? ''),
            path: (string) ($attributes['path'] ?? ''),
            url: (string) ($attributes['url'] ?? ''),
            thumbnailUrl: self::normalizeNullableString($attributes['thumbnail_url'] ?? null),
            fileName: (string) ($attributes['file_name'] ?? ''),
            originalName: (string) ($attributes['original_name'] ?? ''),
            mimeType: (string) ($attributes['mime_type'] ?? ''),
            extension: (string) ($attributes['extension'] ?? ''),
            size: (int) ($attributes['size'] ?? 0),
            width: self::parseNullableInt($attributes['width'] ?? null),
            height: self::parseNullableInt($attributes['height'] ?? null),
            duration: self::parseNullableInt($attributes['duration'] ?? null),
            altText: self::normalizeNullableString($attributes['alt_text'] ?? null),
            title: self::normalizeNullableString($attributes['title'] ?? null),
            caption: self::normalizeNullableString($attributes['caption'] ?? null),
            conversions: is_array($attributes['conversions'] ?? null) ? $attributes['conversions'] : null,
            isPublic: (bool) ($attributes['is_public'] ?? true),
            isOptimized: (bool) ($attributes['is_optimized'] ?? false),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getFolderId(): ?int
    {
        return $this->folderId;
    }

    public function getDisk(): string
    {
        return $this->disk;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnailUrl;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function getOriginalName(): string
    {
        return $this->originalName;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function getAltText(): ?string
    {
        return $this->altText;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getConversions(): ?array
    {
        return $this->conversions;
    }

    public function getIsPublic(): bool
    {
        return $this->isPublic;
    }

    public function getIsOptimized(): bool
    {
        return $this->isOptimized;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
