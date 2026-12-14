<?php

namespace App\Modules\Admin\Presentation\ViewModels\RetreatCategory;

use JsonSerializable;

/**
 * Presentation ViewModel for Retreat Category.
 */
class RetreatCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $retreat_category_name,
        public readonly int $display_order,
        public readonly bool $is_active,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly int $version = 1,
        public readonly ?string $deleted_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $description = null,
    ) {}

    public static function fromEntity($entity): self
    {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            slug: method_exists($entity, 'getSlug') ? $entity->getSlug() : null,
            retreat_category_name: $entity->getRetreatCategoryName(),
            display_order: $entity->getDisplayOrder(),
            is_active: $entity->getIsActive(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deleted_at: $audit->getDeletedAt()?->toDateTimeString(),
            created_at: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updated_at: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            description: method_exists($entity, 'getDescription') ? $entity->getDescription() : null,
        );
    }

    public function toArray(): array
    {
        $createdFormatted = $this->created_at !== '' ? formatDatetime($this->created_at) : null;
        $updatedFormatted = $this->updated_at !== '' ? formatDatetime($this->updated_at) : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'retreat_category_name' => $this->retreat_category_name,
            'description' => $this->description,
            'display_order' => $this->display_order,
            'is_active' => $this->is_active,
            'is_active_label' => $this->is_active ? trans('admin.stats.yes') : trans('admin.stats.no'),
            'is_active_badge' => $this->is_active ? 'success' : 'danger',
            'version' => $this->version,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'creator_name' => $this->created_name,
            'updater_name' => $this->updated_name,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.retreat-category.detail', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.retreat-category.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.retreat-category.delete', $this->id) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
