<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleHero;

class TempleHeroViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $menu_id,
        public readonly ?int $display_type,
        public readonly ?string $title,
        public readonly ?string $description,
        public readonly ?string $background_image,
        public readonly ?string $background_color,
        public readonly ?string $text_color,
        public readonly ?string $source_type,
        public readonly ?int $source_limit,
        public readonly ?int $is_active,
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
            menu_id: $entity->getMenuId(),
            display_type: $entity->getDisplayType(),
            title: $entity->getTitle(),
            description: $entity->getDescription(),
            background_image: $entity->getBackgroundImage(),
            background_color: $entity->getBackgroundColor(),
            text_color: $entity->getTextColor(),
            source_type: $entity->getSourceType(),
            source_limit: $entity->getSourceLimit(),
            is_active: $entity->getIsActive(),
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
