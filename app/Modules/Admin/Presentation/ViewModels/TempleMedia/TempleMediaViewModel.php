<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleMedia;

use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleMediaViewModel extends BaseViewModel
{
    /**
     * @param  array<string, mixed>|null  $conversions
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $folderId,
        public readonly string $disk,
        public readonly string $path,
        public readonly string $url,
        public readonly ?string $thumbnailUrl,
        public readonly string $fileName,
        public readonly string $originalName,
        public readonly string $mimeType,
        public readonly string $extension,
        public readonly int $size,
        public readonly ?int $width,
        public readonly ?int $height,
        public readonly ?int $duration,
        public readonly ?string $altText,
        public readonly ?string $title,
        public readonly ?string $caption,
        public readonly ?array $conversions,
        public readonly bool $isPublic,
        public readonly bool $isOptimized,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleMediaEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            folderId: $entity->getFolderId(),
            disk: $entity->getDisk(),
            path: $entity->getPath(),
            url: $entity->getUrl(),
            thumbnailUrl: $entity->getThumbnailUrl(),
            fileName: $entity->getFileName(),
            originalName: $entity->getOriginalName(),
            mimeType: $entity->getMimeType(),
            extension: $entity->getExtension(),
            size: $entity->getSize(),
            width: $entity->getWidth(),
            height: $entity->getHeight(),
            duration: $entity->getDuration(),
            altText: $entity->getAltText(),
            title: $entity->getTitle(),
            caption: $entity->getCaption(),
            conversions: $entity->getConversions(),
            isPublic: $entity->getIsPublic(),
            isOptimized: $entity->getIsOptimized(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'folder_id' => $this->folderId,
            'disk' => $this->disk,
            'path' => $this->path,
            'url' => $this->url,
            'thumbnail_url' => $this->thumbnailUrl,
            'file_name' => $this->fileName,
            'original_name' => $this->originalName,
            'mime_type' => $this->mimeType,
            'extension' => $this->extension,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
            'duration' => $this->duration,
            'alt_text' => $this->altText,
            'title' => $this->title,
            'caption' => $this->caption,
            'conversions' => $this->conversions,
            'is_public' => $this->isPublic,
            'is_optimized' => $this->isOptimized,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
