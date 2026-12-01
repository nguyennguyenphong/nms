<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleMedia;

class TempleMediaViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $folder_id,
        public readonly ?string $disk,
        public readonly ?string $path,
        public readonly ?string $url,
        public readonly ?string $thumbnail_url,
        public readonly ?string $file_name,
        public readonly ?string $original_name,
        public readonly ?string $mime_type,
        public readonly ?string $extension,
        public readonly ?int $size,
        public readonly ?int $width,
        public readonly ?int $height,
        public readonly ?int $duration,
        public readonly ?string $alt_text,
        public readonly ?string $title,
        public readonly ?string $caption,
        public readonly ?array $conversions,
        public readonly ?int $is_public,
        public readonly ?int $is_optimized,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            folder_id: $entity->getFolderId(),
            disk: $entity->getDisk(),
            path: $entity->getPath(),
            url: $entity->getUrl(),
            thumbnail_url: $entity->getThumbnailUrl(),
            file_name: $entity->getFileName(),
            original_name: $entity->getOriginalName(),
            mime_type: $entity->getMimeType(),
            extension: $entity->getExtension(),
            size: $entity->getSize(),
            width: $entity->getWidth(),
            height: $entity->getHeight(),
            duration: $entity->getDuration(),
            alt_text: $entity->getAltText(),
            title: $entity->getTitle(),
            caption: $entity->getCaption(),
            conversions: $entity->getConversions(),
            is_public: $entity->getIsPublic(),
            is_optimized: $entity->getIsOptimized(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
