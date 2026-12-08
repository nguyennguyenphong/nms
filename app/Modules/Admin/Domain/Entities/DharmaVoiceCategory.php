<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use InvalidArgumentException;

/**
 * Domain entity representing a dharma voice category.
 */
class DharmaVoiceCategory
{
    private const MAX_NAME_LENGTH = 255;

    private const MAX_SLUG_LENGTH = 255;

    private function __construct(
        private int $id,
        private ?string $slug,
        private string $dharmaCategoryName,
        private ?string $description,
        private bool $isActive,
        private int $displayOrder,
        private int $version = 1,
        private AuditMetadata $audit = new AuditMetadata,
    ) {
        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        string $dharmaCategoryName,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            slug: self::normalizeNullableString(
                isset($options['slug']) ? (string) $options['slug'] : null
            ),
            dharmaCategoryName: trim($dharmaCategoryName),
            description: self::normalizeNullableString(
                isset($options['description']) ? (string) $options['description'] : null
            ),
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
            dharmaCategoryName: (string) ($attributes['dharma_category_name'] ?? ''),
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
        string $dharmaCategoryName,
        ?string $description,
        bool $isActive,
        int $displayOrder,
        ?string $slug = null,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->dharmaCategoryName = trim($dharmaCategoryName);
        $this->description = self::normalizeNullableString($description);
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
        $this->slug = self::normalizeNullableString($slug);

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

    public function activate(): void
    {
        $this->isActive = true;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }

    public function isTrashed(): bool
    {
        return $this->audit->getDeletedAt() !== null;
    }

    private function validate(): void
    {
        if ($this->dharmaCategoryName === '') {
            throw new InvalidArgumentException('Dharma voice category name must not be empty.');
        }

        if (mb_strlen($this->dharmaCategoryName) > self::MAX_NAME_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Dharma voice category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
            );
        }

        if ($this->slug !== null && mb_strlen($this->slug) > self::MAX_SLUG_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Dharma voice category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
            );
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDharmaCategoryName(): string
    {
        return $this->dharmaCategoryName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
    }
}
