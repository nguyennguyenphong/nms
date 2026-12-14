<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Domain entity representing a temple event category.
 */
class TempleEventCategory extends BaseCategoryEntity
{
    private function __construct(
        int $id,
        ?string $slug,
        private string $eventCategoryName,
        ?string $description,
        bool $isActive,
        int $displayOrder,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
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
        string $eventCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            slug: self::normalizeNullableString($options['slug'] ?? null),
            eventCategoryName: trim($eventCategoryName),
            description: self::normalizeNullableString($options['description'] ?? null),
            isActive: (bool) ($options['is_active'] ?? true),
            displayOrder: (int) ($options['display_order'] ?? 1),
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
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            eventCategoryName: (string) ($attributes['event_category_name'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
        );
    }

    /**
     * Apply updates to the category while preserving identity and audit info.
     */
    public function applyUpdate(
        string $eventCategoryName,
        ?string $description,
        bool $isActive,
        int $displayOrder,
        ?string $slug = null,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->eventCategoryName = trim($eventCategoryName);
        $this->description = self::normalizeNullableString($description);
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
        $this->slug = self::normalizeNullableString($slug);

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        self::assertNotEmpty($this->eventCategoryName, 'Temple event category name must not be empty.');
        self::assertMaxLength(
            $this->eventCategoryName,
            self::MAX_NAME_LENGTH,
            sprintf('Temple event category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
        );
        $this->validateCategoryBase(
            sprintf('Temple event category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
        );
    }

    public function getEventCategoryName(): string
    {
        return $this->eventCategoryName;
    }
}
