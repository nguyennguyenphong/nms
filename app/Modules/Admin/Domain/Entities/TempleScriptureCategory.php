<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Domain entity representing a temple scripture category.
 */
class TempleScriptureCategory extends BaseCategoryEntity
{
    private function __construct(
        int $id,
        private ?int $parentId,
        private string $scriptureCategoryName,
        ?string $slug,
        ?string $description,
        int $displayOrder,
        int $version = 1,
        bool $isActive = true,
        AuditMetadata $audit = new AuditMetadata,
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
        string $scriptureCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            parentId: self::parseNullableInt($options['parent_id'] ?? null),
            scriptureCategoryName: trim($scriptureCategoryName),
            slug: self::normalizeNullableString($options['slug'] ?? null),
            description: self::normalizeNullableString($options['description'] ?? null),
            displayOrder: (int) ($options['display_order'] ?? 1),
            version: (int) ($options['version'] ?? 1),
            isActive: (bool) ($options['is_active'] ?? true),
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
            scriptureCategoryName: (string) ($attributes['scripture_category_name'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            isActive: (bool) ($attributes['is_active'] ?? true),
            audit: AuditMetadata::fromArray($attributes),
            parentName: isset($attributes['parent_name']) ? (string) $attributes['parent_name'] : null,
        );
    }

    /**
     * Apply updates to the category while preserving identity and audit info.
     */
    public function applyUpdate(
        ?int $parentId,
        string $scriptureCategoryName,
        ?string $slug,
        ?string $description,
        int $displayOrder,
        bool $isActive,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->parentId = $parentId;
        $this->scriptureCategoryName = trim($scriptureCategoryName);
        $this->slug = self::normalizeNullableString($slug);
        $this->description = self::normalizeNullableString($description);
        $this->displayOrder = $displayOrder;
        $this->isActive = $isActive;

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if (mb_strlen($this->scriptureCategoryName) < 2) {
            throw new BusinessException('Tên danh mục kinh sách quá ngắn (tối thiểu 2 ký tự)');
        }

        self::assertMaxLength(
            $this->scriptureCategoryName,
            self::MAX_NAME_LENGTH,
            sprintf('Temple scripture category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
        );

        if ($this->displayOrder < 0) {
            throw new BusinessException('Thứ tự sắp xếp phải lớn hơn hoặc bằng 0');
        }

        if ($this->id > 0 && $this->parentId !== null && $this->parentId === $this->id) {
            throw new BusinessException('Danh mục cha không thể là chính danh mục này');
        }

        $this->validateCategoryBase(
            sprintf('Temple scripture category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getScriptureCategoryName(): string
    {
        return $this->scriptureCategoryName;
    }

    public function getParentName(): ?string
    {
        return $this->parentName;
    }
}
