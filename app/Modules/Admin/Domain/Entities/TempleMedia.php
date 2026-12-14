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
        ?int $folder_id,
        string $disk,
        string $path,
        string $url,
        ?string $thumbnail_url,
        string $file_name,
        string $original_name,
        string $mime_type,
        string $extension,
        int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $alt_text,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        bool $is_public,
        bool $is_optimized,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->folderId = $folder_id;
        $this->disk = $disk;
        $this->path = $path;
        $this->url = $url;
        $this->thumbnailUrl = $thumbnail_url;
        $this->fileName = $file_name;
        $this->originalName = $original_name;
        $this->mimeType = $mime_type;
        $this->extension = $extension;
        $this->size = $size;
        $this->width = $width;
        $this->height = $height;
        $this->duration = $duration;
        $this->altText = $alt_text;
        $this->title = $title;
        $this->caption = $caption;
        $this->conversions = $conversions;
        $this->isPublic = $is_public;
        $this->isOptimized = $is_optimized;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public static function create(
        ?int $folder_id,
        ?string $disk,
        ?string $path,
        ?string $url,
        ?string $thumbnail_url,
        ?string $file_name,
        ?string $original_name,
        ?string $mime_type,
        ?string $extension,
        ?int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $alt_text,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        ?bool $is_public,
        ?bool $is_optimized,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $folder_id,
            (string) ($disk ?? ''),
            (string) ($path ?? ''),
            (string) ($url ?? ''),
            $thumbnail_url,
            (string) ($file_name ?? ''),
            (string) ($original_name ?? ''),
            (string) ($mime_type ?? ''),
            (string) ($extension ?? ''),
            (int) ($size ?? 0),
            $width,
            $height,
            $duration,
            $alt_text,
            $title,
            $caption,
            $conversions,
            (bool) ($is_public ?? true),
            (bool) ($is_optimized ?? false),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public static function update(
        int $id,
        ?int $folder_id,
        ?string $disk,
        ?string $path,
        ?string $url,
        ?string $thumbnail_url,
        ?string $file_name,
        ?string $original_name,
        ?string $mime_type,
        ?string $extension,
        ?int $size,
        ?int $width,
        ?int $height,
        ?int $duration,
        ?string $alt_text,
        ?string $title,
        ?string $caption,
        ?array $conversions,
        ?bool $is_public,
        ?bool $is_optimized,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $folder_id,
            (string) ($disk ?? ''),
            (string) ($path ?? ''),
            (string) ($url ?? ''),
            $thumbnail_url,
            (string) ($file_name ?? ''),
            (string) ($original_name ?? ''),
            (string) ($mime_type ?? ''),
            (string) ($extension ?? ''),
            (int) ($size ?? 0),
            $width,
            $height,
            $duration,
            $alt_text,
            $title,
            $caption,
            $conversions,
            (bool) ($is_public ?? true),
            (bool) ($is_optimized ?? false),
            null,
            null,
            null,
            null,
            $updated_by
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
            folder_id: self::parseNullableInt($attributes['folder_id'] ?? null),
            disk: (string) ($attributes['disk'] ?? ''),
            path: (string) ($attributes['path'] ?? ''),
            url: (string) ($attributes['url'] ?? ''),
            thumbnail_url: self::normalizeNullableString($attributes['thumbnail_url'] ?? null),
            file_name: (string) ($attributes['file_name'] ?? ''),
            original_name: (string) ($attributes['original_name'] ?? ''),
            mime_type: (string) ($attributes['mime_type'] ?? ''),
            extension: (string) ($attributes['extension'] ?? ''),
            size: (int) ($attributes['size'] ?? 0),
            width: self::parseNullableInt($attributes['width'] ?? null),
            height: self::parseNullableInt($attributes['height'] ?? null),
            duration: self::parseNullableInt($attributes['duration'] ?? null),
            alt_text: self::normalizeNullableString($attributes['alt_text'] ?? null),
            title: self::normalizeNullableString($attributes['title'] ?? null),
            caption: self::normalizeNullableString($attributes['caption'] ?? null),
            conversions: is_array($attributes['conversions'] ?? null) ? $attributes['conversions'] : null,
            is_public: (bool) ($attributes['is_public'] ?? true),
            is_optimized: (bool) ($attributes['is_optimized'] ?? false),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
