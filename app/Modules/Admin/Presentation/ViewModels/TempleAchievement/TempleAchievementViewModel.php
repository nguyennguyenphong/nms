<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleAchievement;

use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleAchievementViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $achievementName,
        public readonly ?string $achievementImage,
        public readonly ?string $achievementIcon,
        public readonly ?string $achievementIconColor,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleAchievementEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            achievementName: $entity->getAchievementName(),
            achievementImage: $entity->getAchievementImage(),
            achievementIcon: $entity->getAchievementIcon(),
            achievementIconColor: $entity->getAchievementIconColor(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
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
            'achievement_name' => $this->achievementName,
            'achievement_image' => $this->achievementImage,
            'achievement_icon' => $this->achievementIcon,
            'achievement_icon_color' => $this->achievementIconColor,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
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
