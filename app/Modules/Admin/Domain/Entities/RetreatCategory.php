<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Domain entity representing a retreat category.
 */
class RetreatCategory extends BaseCategoryEntity
{
    private function __construct(
        int $id,
        private string $retreatCategoryName,
        ?string $slug,
        ?string $description,
        int $displayOrder,
        bool $isActive,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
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
        string $retreatCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            retreatCategoryName: trim($retreatCategoryName),
            slug: self::normalizeNullableString($options['slug'] ?? null),
            description: self::normalizeNullableString($options['description'] ?? null),
            displayOrder: (int) ($options['display_order'] ?? 1),
            isActive: (bool) ($options['is_active'] ?? true),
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
            retreatCategoryName: (string) ($attributes['retreat_category_name'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            isActive: (bool) ($attributes['is_active'] ?? true),
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    /**
     * Apply updates to the retreat category while preserving identity and audit info.
     */
    public function applyUpdate(
        string $retreatCategoryName,
        int $displayOrder,
        bool $isActive,
        ?string $slug = null,
        ?string $description = null,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->retreatCategoryName = trim($retreatCategoryName);
        $this->displayOrder = $displayOrder;
        $this->isActive = $isActive;
        $this->slug = self::normalizeNullableString($slug);
        $this->description = self::normalizeNullableString($description);

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        self::assertNotEmpty($this->retreatCategoryName, 'Retreat category name must not be empty.');
        self::assertMaxLength(
            $this->retreatCategoryName,
            self::MAX_NAME_LENGTH,
            sprintf('Retreat category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
        );
        $this->validateCategoryBase(
            sprintf('Retreat category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
    }

    public function getRetreatCategoryName(): string
    {
        return $this->retreatCategoryName;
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
