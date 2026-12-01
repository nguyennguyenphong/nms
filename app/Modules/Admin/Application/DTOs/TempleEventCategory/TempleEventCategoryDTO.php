<?php

namespace App\Modules\Admin\Application\DTOs\TempleEventCategory;

/** Data transfer object for TempleEventCategory operations. */
class TempleEventCategoryDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly string $event_category_name,
        public readonly ?string $slug,
        public readonly int $is_active,
        public readonly ?int $display_order,
        public readonly ?string $description,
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
            event_category_name: (string) ($data['event_category_name'] ?? ''),
            slug: ! empty($data['slug']) ? (string) $data['slug'] : null,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(string $code, array $data, ?int $userId): self
    {
        return new self(
            code: $code,
            event_category_name: (string) ($data['event_category_name'] ?? ''),
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            version: isset($data['version']) ? (int) $data['version'] : 1,
            description: isset($data['description']) ? (string) $data['description'] : null,
            updated_by: $userId, operation: 'update');
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'code' => $this->code,
            'event_category_name' => $this->event_category_name,
            'slug' => $this->slug,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'description' => $this->description,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'code' => $this->code,
            'event_category_name' => $this->event_category_name,
            'slug' => $this->slug,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'version' => $this->version,
            'description' => $this->description,
            'updated_by' => $this->updated_by,
        ];
    }
}
