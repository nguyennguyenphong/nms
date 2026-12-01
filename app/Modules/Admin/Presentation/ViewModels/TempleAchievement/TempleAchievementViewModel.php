<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleAchievement;

class TempleAchievementViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $achievement_name,
        public readonly ?string $achievement_image,
        public readonly ?string $achievement_icon,
        public readonly ?string $achievement_icon_color,
        public readonly ?int $is_active,
        public readonly ?int $display_order,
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
            achievement_name: $entity->getAchievementName(),
            achievement_image: $entity->getAchievementImage(),
            achievement_icon: $entity->getAchievementIcon(),
            achievement_icon_color: $entity->getAchievementIconColor(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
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
