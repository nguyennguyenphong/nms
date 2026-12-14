<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory;

use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleNotificationCategoryViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $parentId,
        public readonly ?string $parentName,
        public readonly string $slug,
        public readonly string $notificationCategoryName,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly int $depthLevel,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy,
        public readonly ?string $updatedBy,
    ) {}

    public static function fromEntity(
        TempleNotificationCategoryEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            parentId: $entity->getParentId(),
            parentName: $entity->getParentName(),
            slug: $entity->getSlug() ?? '',
            notificationCategoryName: $entity->getNotificationCategoryName(),
            description: $entity->getDescription(),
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
            'notification_category_name' => $this->notificationCategoryName,
            'description' => $this->description,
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
