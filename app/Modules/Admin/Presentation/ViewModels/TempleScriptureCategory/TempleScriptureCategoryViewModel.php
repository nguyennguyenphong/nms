<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory;

use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use JsonSerializable;

class TempleScriptureCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parentId,
        public readonly string $scriptureCategoryName,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly int $displayOrder,
        public readonly int $version,
        public readonly bool $isActive,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
        public readonly ?string $parentName = null,
    ) {}

    public static function fromEntity(
        TempleScriptureCategoryEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            parentId: $entity->getParentId(),
            scriptureCategoryName: $entity->getScriptureCategoryName(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            displayOrder: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            isActive: $entity->getIsActive(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            parentName: $entity->getParentName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = $this->createdAt !== '' ? formatDatetime($this->createdAt) : null;
        $updatedFormatted = $this->updatedAt !== '' ? formatDatetime($this->updatedAt) : null;

        return [
            'id' => $this->id,
            'parent_id' => $this->parentId,
            'parent_name' => $this->parentName,
            'scripture_category_name' => $this->scriptureCategoryName,
            'slug' => $this->slug,
            'description' => $this->description,
            'display_order' => $this->displayOrder,
            'version' => $this->version,
            'is_active' => $this->isActive,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
            'detail_url' => $this->id ? route('admin.temple-scripture-category.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.temple-scripture-category.delete', $this->id) : null,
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
