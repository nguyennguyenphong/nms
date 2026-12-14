<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleHero;

use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleHeroViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $menuId,
        public readonly int $displayType,
        public readonly string $title,
        public readonly ?string $description,
        public readonly ?string $backgroundImage,
        public readonly ?string $backgroundColor,
        public readonly ?string $textColor,
        public readonly ?string $sourceType,
        public readonly ?int $sourceLimit,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleHeroEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            menuId: $entity->getMenuId(),
            displayType: $entity->getDisplayType(),
            title: $entity->getTitle(),
            description: $entity->getDescription(),
            backgroundImage: $entity->getBackgroundImage(),
            backgroundColor: $entity->getBackgroundColor(),
            textColor: $entity->getTextColor(),
            sourceType: $entity->getSourceType(),
            sourceLimit: $entity->getSourceLimit(),
            isActive: $entity->getIsActive(),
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
            'menu_id' => $this->menuId,
            'display_type' => $this->displayType,
            'title' => $this->title,
            'description' => $this->description,
            'background_image' => $this->backgroundImage,
            'background_color' => $this->backgroundColor,
            'text_color' => $this->textColor,
            'source_type' => $this->sourceType,
            'source_limit' => $this->sourceLimit,
            'is_active' => $this->isActive,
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
