<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple achievement.
 */
class TempleAchievement extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $achievementName;

    private ?string $achievementImage;

    private ?string $achievementIcon;

    private ?string $achievementIconColor;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $achievementName,
        ?string $achievementImage,
        ?string $achievementIcon,
        ?string $achievementIconColor,
        bool $isActive,
        int $displayOrder,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->achievementName = $achievementName;
        $this->achievementImage = $achievementImage;
        $this->achievementIcon = $achievementIcon;
        $this->achievementIconColor = $achievementIconColor;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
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
        ?string $achievementName,
        ?string $achievementImage,
        ?string $achievementIcon,
        ?string $achievementIconColor,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($achievementName ?? ''),
            $achievementImage,
            $achievementIcon,
            $achievementIconColor,
            (bool) ($isActive ?? true),
            (int) ($displayOrder ?? 0),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $achievementName,
        ?string $achievementImage,
        ?string $achievementIcon,
        ?string $achievementIconColor,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($achievementName ?? ''),
            $achievementImage,
            $achievementIcon,
            $achievementIconColor,
            (bool) ($isActive ?? true),
            (int) ($displayOrder ?? 0),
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
            achievementName: (string) ($attributes['achievement_name'] ?? ''),
            achievementImage: self::normalizeNullableString($attributes['achievement_image'] ?? null),
            achievementIcon: self::normalizeNullableString($attributes['achievement_icon'] ?? null),
            achievementIconColor: self::normalizeNullableString($attributes['achievement_icon_color'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getAchievementName(): string
    {
        return $this->achievementName;
    }

    public function getAchievementImage(): ?string
    {
        return $this->achievementImage;
    }

    public function getAchievementIcon(): ?string
    {
        return $this->achievementIcon;
    }

    public function getAchievementIconColor(): ?string
    {
        return $this->achievementIconColor;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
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
