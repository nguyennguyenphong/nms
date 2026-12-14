<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple hero banner.
 */
class TempleHero extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private ?int $menuId;

    private int $displayType;

    private string $title;

    private ?string $description;

    private ?string $backgroundImage;

    private ?string $backgroundColor;

    private ?string $textColor;

    private ?string $sourceType;

    private ?int $sourceLimit;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?int $menu_id,
        int $display_type,
        string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        bool $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->menuId = $menu_id;
        $this->displayType = $display_type;
        $this->title = $title;
        $this->description = $description;
        $this->backgroundImage = $background_image;
        $this->backgroundColor = $background_color;
        $this->textColor = $text_color;
        $this->sourceType = $source_type;
        $this->sourceLimit = $source_limit;
        $this->isActive = $is_active;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?int $menu_id,
        ?int $display_type,
        ?string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $menu_id,
            (int) ($display_type ?? 0),
            (string) ($title ?? ''),
            $description,
            $background_image,
            $background_color,
            $text_color,
            $source_type,
            $source_limit,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $menu_id,
        ?int $display_type,
        ?string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        ?bool $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $menu_id,
            (int) ($display_type ?? 0),
            (string) ($title ?? ''),
            $description,
            $background_image,
            $background_color,
            $text_color,
            $source_type,
            $source_limit,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            null,
            $updated_by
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
            menu_id: self::parseNullableInt($attributes['menu_id'] ?? null),
            display_type: (int) ($attributes['display_type'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            background_image: self::normalizeNullableString($attributes['background_image'] ?? null),
            background_color: self::normalizeNullableString($attributes['background_color'] ?? null),
            text_color: self::normalizeNullableString($attributes['text_color'] ?? null),
            source_type: self::normalizeNullableString($attributes['source_type'] ?? null),
            source_limit: self::parseNullableInt($attributes['source_limit'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getMenuId(): ?int
    {
        return $this->menuId;
    }

    public function getDisplayType(): int
    {
        return $this->displayType;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBackgroundImage(): ?string
    {
        return $this->backgroundImage;
    }

    public function getBackgroundColor(): ?string
    {
        return $this->backgroundColor;
    }

    public function getTextColor(): ?string
    {
        return $this->textColor;
    }

    public function getSourceType(): ?string
    {
        return $this->sourceType;
    }

    public function getSourceLimit(): ?int
    {
        return $this->sourceLimit;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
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
