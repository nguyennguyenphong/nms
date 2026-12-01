<?php

namespace App\Modules\Admin\Presentation\ViewModels\RetreatCategory;

use JsonSerializable;

/**
 * Presentation ViewModel for Retreat Category.
 */
class RetreatCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $slug,
        public readonly ?string $retreat_category_name,
        public readonly ?int $display_order,
        public readonly ?int $is_active,
        public readonly int $version = 1,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            slug: method_exists($entity, 'getSlug') ? $entity->getSlug() : null,
            retreat_category_name: $entity->getRetreatCategoryName(),
            display_order: $entity->getDisplayOrder(),
            is_active: $entity->getIsActive(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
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

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'slug' => $this->slug,
            'retreat_category_name' => $this->retreat_category_name,
            'display_order' => $this->display_order,
            'is_active' => $this->is_active,
            'is_active_label' => $this->is_active === 1 ? 'Hiển thị' : 'Ẩn',
            'is_active_badge' => $this->is_active === 1 ? 'success' : 'danger',
            'version' => $this->version,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'detail_url' => $this->code ? route('admin.retreat-category.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.retreat-category.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
