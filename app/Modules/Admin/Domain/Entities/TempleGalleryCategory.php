<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Domain entity representing a temple gallery category.
 */
class TempleGalleryCategory extends BaseCategoryEntity
{
    private function __construct(
        int $id,
        private ?int $parentId,
        ?string $slug,
        private string $galleryCategoryName,
        ?string $description,
        private ?string $coverImage,
        bool $isActive,
        int $displayOrder,
        private int $depthLevel = 1,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $parentName = null,
        private ?string $createdName = null,
        private ?string $updatedName = null,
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
        string $galleryCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            parentId: self::parseNullableInt($options['parent_id'] ?? null),
            slug: self::normalizeNullableString($options['slug'] ?? null),
            galleryCategoryName: trim($galleryCategoryName),
            description: self::normalizeNullableString($options['description'] ?? null),
            coverImage: self::normalizeNullableString($options['cover_image'] ?? null),
            isActive: (bool) ($options['is_active'] ?? true),
            displayOrder: (int) ($options['display_order'] ?? 1),
            depthLevel: (int) ($options['depth_level'] ?? 1),
            version: (int) ($options['version'] ?? 1),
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
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            galleryCategoryName: (string) ($attributes['gallery_category_name'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            coverImage: self::normalizeNullableString($attributes['cover_image'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            depthLevel: (int) ($attributes['depth_level'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            parentName: isset($attributes['parent_name']) ? (string) $attributes['parent_name'] : null,
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    /**
     * Apply updates to the gallery category while preserving identity and audit info.
     */
    public function applyUpdate(
        ?int $parentId,
        string $galleryCategoryName,
        ?string $description,
        ?string $coverImage,
        bool $isActive,
        int $displayOrder,
        int $depthLevel,
        ?string $slug = null,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->parentId = $parentId;
        $this->galleryCategoryName = trim($galleryCategoryName);
        $this->description = self::normalizeNullableString($description);
        $this->coverImage = self::normalizeNullableString($coverImage);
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
        self::assertNotEmpty($this->galleryCategoryName, 'Temple gallery category name must not be empty.');
        self::assertMaxLength(
            $this->galleryCategoryName,
            self::MAX_NAME_LENGTH,
            sprintf('Temple gallery category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
        );
        $this->validateCategoryBase(
            sprintf('Temple gallery category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getParentName(): ?string
    {
        return $this->parentName;
    }

    public function getGalleryCategoryName(): string
    {
        return $this->galleryCategoryName;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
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
}
