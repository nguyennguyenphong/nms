<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleGalleryCategory;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleGalleryCategoryViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parentId,
        public readonly ?string $parentName,
        public readonly string $slug,
        public readonly string $galleryCategoryName,
        public readonly ?string $description,
        public readonly ?string $coverImage,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly int $depthLevel,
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
            parentId: $entity->getParentId(),
            parentName: $entity->getParentName(),
            slug: $entity->getSlug() ?? '',
            galleryCategoryName: $entity->getGalleryCategoryName(),
            description: $entity->getDescription(),
            coverImage: $entity->getCoverImage(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            depthLevel: $entity->getDepthLevel(),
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
            'parent_id' => $this->parentId,
            'parent_name' => $this->parentName,
            'slug' => $this->slug,
            'gallery_category_name' => $this->galleryCategoryName,
            'description' => $this->description,
            'cover_image' => $this->coverImage,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'depth_level' => $this->depthLevel,
            'version' => $this->version,
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
        ];
    }
}
