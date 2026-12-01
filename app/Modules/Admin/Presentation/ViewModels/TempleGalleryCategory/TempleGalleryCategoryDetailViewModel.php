<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;

class TempleGalleryCategoryDetailViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $parent_id,
        public readonly ?string $parent_name,
        public readonly ?string $slug,
        public readonly ?string $gallery_category_name,
        public readonly ?string $description,
        public readonly ?string $cover_image,
        public readonly ?int $is_active,
        public readonly ?int $display_order,
        public readonly int $depth_level,
        public readonly int $version,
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

    public static function fromEntity(TempleGalleryCategoryEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            parent_id: $entity->getParentId(),
            parent_name: $entity->getParentName(),
            slug: $entity->getSlug(),
            gallery_category_name: $entity->getGalleryCategoryName(),
            description: $entity->getDescription(),
            cover_image: $entity->getCoverImage(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
            depth_level: $entity->getDepthLevel(),
            version: $entity->getVersion(),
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
