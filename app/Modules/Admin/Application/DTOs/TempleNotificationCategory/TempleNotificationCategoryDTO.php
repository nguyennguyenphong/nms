<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleNotificationCategory;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleNotificationCategory operations. */
class TempleNotificationCategoryDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $notificationCategoryName,
        public readonly ?string $slug,
        public readonly ?int $parentId,
        public readonly ?string $description,
        public readonly ?int $displayOrder,
        public readonly bool $isActive,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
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
            notificationCategoryName: (string) $data['notification_category_name'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            description: $data['description'] ?? null,
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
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
            notificationCategoryName: (string) $data['notification_category_name'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            parentId: self::parsePositiveInt($data['parent_id'] ?? null),
            description: $data['description'] ?? null,
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            version: (int) ($data['version'] ?? 1),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            updatedBy: $userId,
            operation: 'update',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'notification_category_name' => $this->notificationCategoryName,
            'slug' => $this->slug,
            'parent_id' => $this->parentId,
            'description' => $this->description,
            'display_order' => $this->displayOrder,
            'is_active' => $this->isActive,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }
}
