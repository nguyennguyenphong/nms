<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleScriptureCategory;

/**
 * Data transfer object for TempleScriptureCategory operations.
 */
class TempleScriptureCategoryDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $parentId,
        public readonly string $scriptureCategoryName,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?int $displayOrder,
        public readonly bool $isActive,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $version = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            id: null,
            parentId: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            scriptureCategoryName: trim((string) ($data['scripture_category_name'] ?? '')),
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? trim((string) $data['slug']) : null,
            description: isset($data['description']) && trim((string) $data['description']) !== '' ? trim((string) $data['description']) : null,
            displayOrder: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            updatedBy: $userId,
            createdBy: $userId,
            version: 1,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            parentId: ! empty($data['parent_id']) ? (int) $data['parent_id'] : null,
            scriptureCategoryName: trim((string) ($data['scripture_category_name'] ?? '')),
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? trim((string) $data['slug']) : null,
            description: array_key_exists('description', $data) && $data['description'] !== null && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
            displayOrder: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            updatedBy: $userId,
            version: isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : null,
        );
    }
}
