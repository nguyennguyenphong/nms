<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleMenu;

use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleMenuViewModel extends BaseViewModel
{
    /**
     * @param  array<string, string>  $titleTranslations
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly array $titleTranslations,
        public readonly ?string $slug,
        public readonly ?string $link,
        public readonly ?string $icon,
        public readonly ?string $tar,
        public readonly ?int $parentId,
        public readonly int $displayOrder,
        public readonly int $depth,
        public readonly string $guardName,
        public readonly string $visibility,
        public readonly string $type,
        public readonly ?int $referenceId,
        public readonly bool $isActive,
        public readonly bool $isSystem,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleMenuEntity $entity): self
    {
        $titleTranslations = $entity->getTitle();

        return new self(
            id: $entity->getId(),
            title: (string) ($titleTranslations['vi'] ?? array_values($titleTranslations)[0] ?? ''),
            titleTranslations: $titleTranslations,
            slug: $entity->getSlug(),
            link: $entity->getLink(),
            icon: $entity->getIcon(),
            tar: $entity->getTarget(),
            parentId: $entity->getParentId(),
            displayOrder: $entity->getDisplayOrder(),
            depth: $entity->getDepth(),
            guardName: $entity->getGuardName(),
            visibility: $entity->getVisibility(),
            type: $entity->getType(),
            referenceId: $entity->getReferenceId(),
            isActive: $entity->getIsActive(),
            isSystem: $entity->getIsSystem(),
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
            'title' => $this->title,
            'title_translations' => $this->titleTranslations,
            'slug' => $this->slug,
            'link' => $this->link,
            'icon' => $this->icon,
            'tar' => $this->tar,
            'parent_id' => $this->parentId,
            'display_order' => $this->displayOrder,
            'depth' => $this->depth,
            'guard_name' => $this->guardName,
            'visibility' => $this->visibility,
            'type' => $this->type,
            'reference_id' => $this->referenceId,
            'is_active' => $this->isActive,
            'is_system' => $this->isSystem,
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
