<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory;

class TempleScriptureCategoryDetailViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly ?int $parent_id,
        public readonly string $scripture_category_name,
        public readonly ?string $slug,
        public readonly ?string $icon,
        public readonly ?string $description,
        public readonly int $display_order,
        public readonly int $version,
        public readonly int $is_active,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?string $created_by,
        public readonly ?string $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_code,
        public readonly ?string $parent_name
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            parent_id: $entity->getParentId(),
            scripture_category_name: $entity->getScriptureCategoryName(),
            slug: $entity->getSlug(),
            icon: $entity->getIcon(),
            description: $entity->getDescription(),
            display_order: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            is_active: $entity->getIsActive(),
            deleted_at: $entity->getDeletedAt(),
            created_at: $entity->getCreatedAt(),
            updated_at: $entity->getUpdatedAt(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            created_code: $entity->getCreatedCode(),
            updated_code: $entity->getUpdatedCode(),
            parent_name: $entity->getParentName()
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
