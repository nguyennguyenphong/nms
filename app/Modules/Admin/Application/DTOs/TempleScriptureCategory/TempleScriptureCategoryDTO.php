<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleScriptureCategory;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for TempleScriptureCategory operations.
 */
class TempleScriptureCategoryDTO extends BaseDTO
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
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            id: null,
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            scriptureCategoryName: trim((string) ($data['scripture_category_name'] ?? '')),
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::normalizeNullableString($data['description'] ?? null),
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            updatedBy: $userId,
            createdBy: $userId,
            version: 1,
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            scriptureCategoryName: trim((string) ($data['scripture_category_name'] ?? '')),
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::normalizeNullableString($data['description'] ?? null),
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            updatedBy: $userId,
            version: self::parseNullableInt($data['version'] ?? null),
        );
    }
}
