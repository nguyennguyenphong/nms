<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationCategory;

use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use JsonSerializable;

class TempleNotificationCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $parent_id,
        public readonly string $notification_category_name,
        public readonly ?string $slug,
        public readonly ?string $icon,
        public readonly ?string $description,
        public readonly ?int $display_order,
        public readonly int $version,
        public readonly ?int $is_active,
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

    public static function fromEntity(TempleNotificationCategoryEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            parent_id: $entity->getParentId(),
            notification_category_name: $entity->getNotificationCategoryName(),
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
        return [
            'id' => $this->id,
            'code' => $this->code,
            'parent_id' => $this->parent_id,
            'notification_category_name' => $this->notification_category_name,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'description' => $this->description,
            'display_order' => $this->display_order,
            'version' => $this->version,
            'is_active' => $this->is_active,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name,
            'updated_name' => $this->updated_name,
            'created_code' => $this->created_code,
            'updated_code' => $this->updated_code,
            'parent_name' => $this->parent_name,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
