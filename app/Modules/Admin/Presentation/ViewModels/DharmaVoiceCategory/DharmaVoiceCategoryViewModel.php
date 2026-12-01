<?php

namespace App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory;

use JsonSerializable;

class DharmaVoiceCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly string $dharma_category_name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly int $display_order,
        public readonly int $is_active,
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
            dharma_category_name: $entity->getDharmaCategoryName(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            display_order: $entity->getDisplayOrder(),
            is_active: $entity->getIsActive(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: method_exists($entity, 'getCreatedCode') ? $entity->getCreatedCode() : null,
            updated_name: $entity->getUpdatedName(),
            updated_code: method_exists($entity, 'getUpdatedCode') ? $entity->getUpdatedCode() : null
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'dharma_category_name' => $this->dharma_category_name,
            'slug' => $this->slug,
            'description' => $this->description,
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
            'detail_url' => $this->code ? route('admin.dharma-voice-category.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.dharma-voice-category.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
