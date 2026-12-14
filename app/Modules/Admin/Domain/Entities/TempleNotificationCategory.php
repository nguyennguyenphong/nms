<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Domain entity representing a temple notification category.
 */
class TempleNotificationCategory extends BaseCategoryEntity
{
    private function __construct(
        int $id,
        private ?int $parentId,
        private string $notificationCategoryName,
        ?string $slug,
        ?string $description,
        int $displayOrder,
        int $version,
        bool $isActive,
        private int $depthLevel = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $createdName = null,
        private ?string $updatedName = null,
        private ?string $parentName = null,
    ) {
        $this->initializeCategoryBase(
            id: $id,
            slug: $slug,
            description: $description,
            isActive: $isActive,
            displayOrder: $displayOrder,
            version: $version,
            audit: $audit,
        );

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        string $notificationCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            parentId: self::parseNullableInt($options['parent_id'] ?? null),
            notificationCategoryName: trim($notificationCategoryName),
            slug: self::normalizeNullableString($options['slug'] ?? null),
            description: self::normalizeNullableString($options['description'] ?? null),
            displayOrder: (int) ($options['display_order'] ?? 1),
            version: (int) ($options['version'] ?? 1),
            isActive: (bool) ($options['is_active'] ?? true),
            depthLevel: (int) ($options['depth_level'] ?? 1),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            parentId: self::parseNullableInt($attributes['parent_id'] ?? null),
            notificationCategoryName: (string) ($attributes['notification_category_name'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            isActive: (bool) ($attributes['is_active'] ?? true),
            depthLevel: (int) ($attributes['depth_level'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            parentName: isset($attributes['parent_name']) ? (string) $attributes['parent_name'] : null,
        );
    }

    /**
     * Apply updates to the notification category while preserving identity and audit info.
     */
    public function applyUpdate(
        ?int $parentId,
        string $notificationCategoryName,
        ?string $description,
        bool $isActive,
        int $displayOrder,
        int $depthLevel,
        ?string $slug = null,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->parentId = $parentId;
        $this->notificationCategoryName = trim($notificationCategoryName);
        $this->description = self::normalizeNullableString($description);
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
        $this->depthLevel = $depthLevel;
        $this->slug = self::normalizeNullableString($slug);

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if (mb_strlen($this->notificationCategoryName) < 2) {
            throw new BusinessException('Tên danh mục thông báo phải có ít nhất 2 ký tự.');
        }

        self::assertMaxLength(
            $this->notificationCategoryName,
            self::MAX_NAME_LENGTH,
            sprintf('Temple notification category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
        );

        if ($this->displayOrder < 0 || $this->displayOrder > 9998) {
            throw new BusinessException('Thứ tự hiển thị phải từ 0 đến 9998.');
        }

        if ($this->depthLevel < 1 || $this->depthLevel > 3) {
            throw new BusinessException('Cấp độ danh mục thông báo chỉ được phép từ 1 đến 3.');
        }

        $this->validateCategoryBase(
            sprintf('Temple notification category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getNotificationCategoryName(): string
    {
        return $this->notificationCategoryName;
    }

    public function getDepthLevel(): int
    {
        return $this->depthLevel;
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }

    public function getParentName(): ?string
    {
        return $this->parentName;
    }
}
