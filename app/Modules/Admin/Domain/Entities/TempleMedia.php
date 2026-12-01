<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleMedia
{
    private ?int $id;

    private ?string $code;

    private ?int $folder_id;

    private ?string $disk;

    private ?string $path;

    private ?string $url;

    private ?string $thumbnail_url;

    private ?string $file_name;

    private ?string $original_name;

    private ?string $mime_type;

    private ?string $extension;

    private ?int $size;

    private ?int $width;

    private ?int $height;

    private ?int $duration;

    private ?string $alt_text;

    private ?string $title;

    private ?string $caption;

    private ?array $conversions;

    private ?int $is_public;

    private ?int $is_optimized;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?int $is_public,
        ?int $is_optimized,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->folder_id = $folder_id;
        $this->disk = $disk;
        $this->path = $path;
        $this->url = $url;
        $this->thumbnail_url = $thumbnail_url;
        $this->file_name = $file_name;
        $this->original_name = $original_name;
        $this->mime_type = $mime_type;
        $this->extension = $extension;
        $this->size = $size;
        $this->width = $width;
        $this->height = $height;
        $this->duration = $duration;
        $this->alt_text = $alt_text;
        $this->title = $title;
        $this->caption = $caption;
        $this->conversions = $conversions;
        $this->is_public = $is_public;
        $this->is_optimized = $is_optimized;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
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
        ?int $is_public,
        ?int $is_optimized,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $folder_id,
            $disk,
            $path,
            $url,
            $thumbnail_url,
            $file_name,
            $original_name,
            $mime_type,
            $extension,
            $size,
            $width,
            $height,
            $duration,
            $alt_text,
            $title,
            $caption,
            $conversions,
            $is_public,
            $is_optimized,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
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
        ?int $is_public,
        ?int $is_optimized,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $folder_id,
            $disk,
            $path,
            $url,
            $thumbnail_url,
            $file_name,
            $original_name,
            $mime_type,
            $extension,
            $size,
            $width,
            $height,
            $duration,
            $alt_text,
            $title,
            $caption,
            $conversions,
            $is_public,
            $is_optimized,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getFolderId(): ?int
    {
        return $this->folder_id;
    }

    public function getDisk(): ?string
    {
        return $this->disk;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail_url;
    }

    public function getFileName(): ?string
    {
        return $this->file_name;
    }

    public function getOriginalName(): ?string
    {
        return $this->original_name;
    }

    public function getMimeType(): ?string
    {
        return $this->mime_type;
    }

    public function getExtension(): ?string
    {
        return $this->extension;
    }

    public function getSize(): ?int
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
        return $this->alt_text;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    public function getConversions(): ?array
    {
        return $this->conversions;
    }

    public function getIsPublic(): ?int
    {
        return $this->is_public;
    }

    public function getIsOptimized(): ?int
    {
        return $this->is_optimized;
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
