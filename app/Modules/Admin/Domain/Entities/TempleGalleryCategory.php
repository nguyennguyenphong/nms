<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain entity representing a temple gallery category.
 */
class TempleGalleryCategory
{
    private const MAX_NAME_LENGTH = 255;

    private const MAX_SLUG_LENGTH = 255;

    public function __construct(
        private int $id,
        private ?int $parent_id,
        private string $slug,
        private string $gallery_category_name,
        private ?string $description = null,
        private ?string $cover_image = null,
        private bool $is_active = true,
        private int $display_order = 1,
        private int $depth_level = 1,
        private int $version = 1,
        private ?Carbon $deleted_at = null,
        private ?Carbon $created_at = null,
        private ?Carbon $updated_at = null,
        private ?int $created_by = null,
        private ?int $updated_by = null,
        private ?string $parent_name = null,
        private ?string $created_name = null,
        private ?string $updated_name = null,
        private ?AuditMetadata $audit = null,
    ) {
        $this->audit ??= new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->validate();
    }

    public static function create(
        ?int $parent_id,
        ?string $slug,
        string $gallery_category_name,
        ?string $description = null,
        ?string $cover_image = null,
        int $display_order = 1,
        bool $is_active = true,
        int $depth_level = 1,
        ?int $created_by = null,
        ?int $updated_by = null,
    ): self {
        return new self(
            id: 0,
            parent_id: $parent_id,
            slug: trim((string) $slug),
            gallery_category_name: trim($gallery_category_name),
            description: self::normalizeNullableString($description),
            cover_image: self::normalizeNullableString($cover_image),
            is_active: $is_active,
            display_order: $display_order,
            depth_level: $depth_level,
            version: 1,
            created_by: $created_by,
            updated_by: $updated_by,
        );
    }

    public function applyUpdate(
        ?int $parent_id,
        string $gallery_category_name,
        ?string $description,
        ?string $cover_image,
        bool $is_active,
        int $display_order,
        int $depth_level,
        string $slug,
        ?int $updated_by = null,
        ?int $version = null,
    ): void {
        $this->parent_id = $parent_id;
        $this->gallery_category_name = trim($gallery_category_name);
        $this->description = self::normalizeNullableString($description);
        $this->cover_image = self::normalizeNullableString($cover_image);
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->depth_level = $depth_level;
        $this->slug = trim($slug);
        $this->updated_by = $updated_by ?? $this->updated_by;

        $this->audit = new AuditMetadata(
            deletedAt: $this->deleted_at,
            createdAt: $this->created_at,
            updatedAt: $this->updated_at,
            createdBy: $this->created_by,
            updatedBy: $this->updated_by,
        );

        if ($version !== null) {
            $this->version = $version;
        }

        $this->validate();
    }

    private function validate(): void
    {
        if (trim($this->gallery_category_name) === '') {
            throw new InvalidArgumentException('Temple gallery category name must not be empty.');
        }

        if (mb_strlen($this->gallery_category_name) > self::MAX_NAME_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Temple gallery category name must not exceed %d characters.', self::MAX_NAME_LENGTH)
            );
        }

        if (mb_strlen($this->slug) > self::MAX_SLUG_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('Temple gallery category slug must not exceed %d characters.', self::MAX_SLUG_LENGTH)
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

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getParentName(): ?string
    {
        return $this->parent_name;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getGalleryCategoryName(): string
    {
        return $this->gallery_category_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCoverImage(): ?string
    {
        return $this->cover_image;
    }

    public function getIsActive(): bool
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): int
    {
        return $this->display_order;
    }

    public function getDepthLevel(): int
    {
        return $this->depth_level;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
    }
}
