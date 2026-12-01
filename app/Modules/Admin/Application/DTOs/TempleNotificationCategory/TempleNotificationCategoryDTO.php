<?php

namespace App\Modules\Admin\Application\DTOs\TempleNotificationCategory;

/** Data transfer object for TempleNotificationCategory operations. */
class TempleNotificationCategoryDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly string $notification_category_name,
        public readonly ?string $slug,
        public readonly ?int $parent_id,
        public readonly ?string $icon,
        public readonly ?string $description,
        public readonly ?int $display_order,
        public readonly int $is_active,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            code: ! empty($data['code']) ? (string) $data['code'] : null,
            notification_category_name: (string) $data['notification_category_name'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            parent_id: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            icon: $data['icon'] ?? null,
            description: $data['description'] ?? null,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            created_by: $userId,
            updated_by: $userId,
            operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, string $code, ?int $userId): self
    {
        return new self(
            code: $code,
            notification_category_name: (string) $data['notification_category_name'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            parent_id: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            icon: $data['icon'] ?? null,
            description: $data['description'] ?? null,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            version: (int) ($data['version'] ?? 1),
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            updated_by: $userId,
            operation: 'update');
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'notification_category_name' => $this->notification_category_name,
            'slug' => $this->slug,
            'parent_id' => $this->parent_id,
            'icon' => $this->icon,
            'description' => $this->description,
            'display_order' => $this->display_order,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}
