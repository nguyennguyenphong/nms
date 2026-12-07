<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleEventCategory;

use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use JsonSerializable;

class TempleEventCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $eventCategoryName,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
    ) {}

    public static function fromEntity(
        TempleEventCategoryEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            slug: $entity->getSlug(),
            eventCategoryName: $entity->getEventCategoryName(),
            description: $entity->getDescription(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'event_category_name' => $this->eventCategoryName,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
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
