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
        ?int $menuId,
        int $displayType,
        string $title,
        ?string $description,
        ?string $backgroundImage,
        ?string $backgroundColor,
        ?string $textColor,
        ?string $sourceType,
        ?int $sourceLimit,
        bool $isActive,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->menuId = $menuId;
        $this->displayType = $displayType;
        $this->title = $title;
        $this->description = $description;
        $this->backgroundImage = $backgroundImage;
        $this->backgroundColor = $backgroundColor;
        $this->textColor = $textColor;
        $this->sourceType = $sourceType;
        $this->sourceLimit = $sourceLimit;
        $this->isActive = $isActive;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?int $menuId,
        ?int $displayType,
        ?string $title,
        ?string $description,
        ?string $backgroundImage,
        ?string $backgroundColor,
        ?string $textColor,
        ?string $sourceType,
        ?int $sourceLimit,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $menuId,
            (int) ($displayType ?? 0),
            (string) ($title ?? ''),
            $description,
            $backgroundImage,
            $backgroundColor,
            $textColor,
            $sourceType,
            $sourceLimit,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $menuId,
        ?int $displayType,
        ?string $title,
        ?string $description,
        ?string $backgroundImage,
        ?string $backgroundColor,
        ?string $textColor,
        ?string $sourceType,
        ?int $sourceLimit,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $menuId,
            (int) ($displayType ?? 0),
            (string) ($title ?? ''),
            $description,
            $backgroundImage,
            $backgroundColor,
            $textColor,
            $sourceType,
            $sourceLimit,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            null,
            $updatedBy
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
            menuId: self::parseNullableInt($attributes['menu_id'] ?? null),
            displayType: (int) ($attributes['display_type'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            backgroundImage: self::normalizeNullableString($attributes['background_image'] ?? null),
            backgroundColor: self::normalizeNullableString($attributes['background_color'] ?? null),
            textColor: self::normalizeNullableString($attributes['text_color'] ?? null),
            sourceType: self::normalizeNullableString($attributes['source_type'] ?? null),
            sourceLimit: self::parseNullableInt($attributes['source_limit'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
