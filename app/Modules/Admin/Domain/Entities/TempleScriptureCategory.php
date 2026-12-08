<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use InvalidArgumentException;

/**
 * Domain entity representing a temple scripture category.
 */
class TempleScriptureCategory
{
    private const MAX_NAME_LENGTH = 255;

    private const MAX_SLUG_LENGTH = 255;

    private function __construct(
        private int $id,
        private ?int $parentId,
        private string $scriptureCategoryName,
        private ?string $slug,
        private ?string $description,
        private int $displayOrder,
        private int $version = 1,
        private bool $isActive = true,
        private AuditMetadata $audit = new AuditMetadata,
        private ?string $parentName = null,
    ) {
        $this->validate();
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public static function create(
        string $scriptureCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            parentId: isset($options['parent_id']) && $options['parent_id'] !== null ? (int) $options['parent_id'] : null,
            scriptureCategoryName: trim($scriptureCategoryName),
            slug: self::normalizeNullableString(isset($options['slug']) ? (string) $options['slug'] : null),
            description: self::normalizeNullableString(isset($options['description']) ? (string) $options['description'] : null),
            displayOrder: (int) ($options['display_order'] ?? 1),
            version: (int) ($options['version'] ?? 1),
            isActive: (bool) ($options['is_active'] ?? true),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            parentId: isset($attributes['parent_id']) && $attributes['parent_id'] !== null ? (int) $attributes['parent_id'] : null,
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

        if ($updatedBy !== null || $this->audit->getCreatedBy() !== null) {
            $this->audit = new AuditMetadata(
                deletedAt: $this->audit->getDeletedAt(),
                createdAt: $this->audit->getCreatedAt(),
                updatedAt: $this->audit->getUpdatedAt(),
                createdBy: $this->audit->getCreatedBy(),
                updatedBy: $updatedBy ?? $this->audit->getUpdatedBy(),
            );
        }

        if ($version !== null) {
            $this->version = $version;
        }

        $this->validate();
    }

    private function validate(): void
    {
        if (mb_strlen($this->scriptureCategoryName) < 2) {
            throw new BusinessException('Tên danh mục kinh sách quá ngắn (tối thiểu 2 ký tự)');
        }

        if (mb_strlen($this->scriptureCategoryName) > self::MAX_NAME_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Temple scripture category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
            );
        }

        if ($this->slug !== null && mb_strlen($this->slug) > self::MAX_SLUG_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Temple scripture category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
            );
        }

        if ($this->displayOrder < 0) {
            throw new BusinessException('Thứ tự sắp xếp phải lớn hơn hoặc bằng 0');
        }

        if ($this->id > 0 && $this->parentId !== null && $this->parentId === $this->id) {
            throw new BusinessException('Danh mục cha không thể là chính danh mục này');
        }

        if ($this->version < 1) {
            throw new InvalidArgumentException('Version must be greater than or equal to 1.');
        }
    }

    private static function normalizeNullableString(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getScriptureCategoryName(): string
    {
        return $this->scriptureCategoryName;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
    }

    public function getParentName(): ?string
    {
        return $this->parentName;
    }
}
