<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use JsonSerializable;

class TempleGalleryCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parent_id,
        public readonly ?string $parent_name,
        public readonly string $slug,
        public readonly string $gallery_category_name,
        public readonly ?string $description,
        public readonly ?string $cover_image,
        public readonly bool $is_active,
        public readonly int $display_order,
        public readonly int $depth_level,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
    ) {}

    public static function fromEntity(
        TempleGalleryCategoryEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            parent_id: $entity->getParentId(),
            parent_name: $entity->getParentName(),
            slug: $entity->getSlug() ?? '',
            gallery_category_name: $entity->getGalleryCategoryName(),
            description: $entity->getDescription(),
            cover_image: $entity->getCoverImage(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
            depth_level: $entity->getDepthLevel(),
            version: $entity->getVersion(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy ?? $entity->getCreatedName(),
            updatedBy: $updatedBy ?? $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'parent_name' => $this->parent_name,
            'slug' => $this->slug,
            'gallery_category_name' => $this->gallery_category_name,
            'description' => $this->description,
            'cover_image' => $this->cover_image,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'depth_level' => $this->depth_level,
            'version' => $this->version,
            'created_at' => $this->createdAt !== '' ? formatDatetime($this->createdAt) : null,
            'updated_at' => $this->updatedAt !== '' ? formatDatetime($this->updatedAt) : null,
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
