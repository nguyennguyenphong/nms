<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use JsonSerializable;

class TempleGalleryCategoryViewModel implements JsonSerializable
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

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'parent_id' => $this->parent_id,
            'parent_name' => $this->parent_name ?? '— (Gốc)',
            'slug' => $this->slug,
            'gallery_category_name' => $this->gallery_category_name,
            'description' => $this->description,
            'cover_image' => $this->cover_image,
            'is_active' => $this->is_active,
            'is_active_label' => $this->is_active === 1 ? 'Hiển thị' : 'Ẩn',
            'is_active_badge' => $this->is_active === 1 ? 'success' : 'danger',
            'display_order' => $this->display_order,
            'depth_level' => $this->depth_level,
            'version' => $this->version,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name ?? '-',
            'created_code' => $this->created_code,
            'updated_name' => $this->updated_name ?? '-',
            'updated_code' => $this->updated_code,
            'detail_url' => $this->code ? route('admin.temple-gallery-category.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.temple-gallery-category.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
