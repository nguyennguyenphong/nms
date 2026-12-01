<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleScriptureCategory;

use Carbon\CarbonInterface;
use JsonSerializable;

class TempleScriptureCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly ?int $parent_id,
        public readonly string $scripture_category_name,
        public readonly ?string $slug,
        public readonly ?string $icon,
        public readonly ?string $description,
        public readonly int $display_order,
        public readonly int $version,
        public readonly int $is_active,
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

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            parent_id: $entity->getParentId(),
            scripture_category_name: $entity->getScriptureCategoryName(),
            slug: $entity->getSlug(),
            icon: $entity->getIcon(),
            description: $entity->getDescription(),
            display_order: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            is_active: $entity->getIsActive(),
            deleted_at: $entity->getDeletedAt() instanceof CarbonInterface ? $entity->getDeletedAt()->toDateTimeString() : (is_string($entity->getDeletedAt()) ? $entity->getDeletedAt() : null),
            created_at: $entity->getCreatedAt() instanceof CarbonInterface ? $entity->getCreatedAt()->toDateTimeString() : (is_string($entity->getCreatedAt()) ? $entity->getCreatedAt() : null),
            updated_at: $entity->getUpdatedAt() instanceof CarbonInterface ? $entity->getUpdatedAt()->toDateTimeString() : (is_string($entity->getUpdatedAt()) ? $entity->getUpdatedAt() : null),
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
            'parent_name' => $this->parent_name,
            'scripture_category_name' => $this->scripture_category_name,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'description' => $this->description,
            'display_order' => $this->display_order,
            'version' => $this->version,
            'is_active' => $this->is_active,
            'is_active_label' => $this->is_active === 1 ? 'Hiển thị' : 'Ẩn',
            'is_active_badge' => $this->is_active === 1 ? 'success' : 'danger',
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name ?? '-',
            'created_code' => $this->created_code,
            'updated_name' => $this->updated_name ?? '-',
            'updated_code' => $this->updated_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'detail_url' => $this->code ? route('admin.temple-scripture-category.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.temple-scripture-category.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
