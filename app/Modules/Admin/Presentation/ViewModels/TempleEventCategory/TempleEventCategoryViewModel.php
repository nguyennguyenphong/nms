<?php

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
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
    ) {}

    /**
     * Create a view model instance from a domain entity.
     *
     * @param  TempleEventCategoryEntity  $entity  The domain entity.
     * @return self The view model instance.
     */
    public static function fromEntity(TempleEventCategoryEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            slug: $entity->getSlug(),
            eventCategoryName: $entity->getEventCategoryName(),
            description: $entity->getDescription(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
        );
    }

    /**
     * Convert the view model to an array representation.
     *
     * @return array The array representation of the view model.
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
            'created_at' => formatDatetime($this->createdAt),
            'updated_at' => formatDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }

    /**
     * Specify data which should be serialized to JSON.
     *
     * @return array The data to be serialized.
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
