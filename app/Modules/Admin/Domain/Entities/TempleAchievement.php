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
        string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        bool $is_active,
        int $display_order,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->achievementName = $achievement_name;
        $this->achievementImage = $achievement_image;
        $this->achievementIcon = $achievement_icon;
        $this->achievementIconColor = $achievement_icon_color;
        $this->isActive = $is_active;
        $this->displayOrder = $display_order;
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
        ?string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        ?bool $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($achievement_name ?? ''),
            $achievement_image,
            $achievement_icon,
            $achievement_icon_color,
            (bool) ($is_active ?? true),
            (int) ($display_order ?? 0),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        ?bool $is_active,
        ?int $display_order,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($achievement_name ?? ''),
            $achievement_image,
            $achievement_icon,
            $achievement_icon_color,
            (bool) ($is_active ?? true),
            (int) ($display_order ?? 0),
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
            achievement_name: (string) ($attributes['achievement_name'] ?? ''),
            achievement_image: self::normalizeNullableString($attributes['achievement_image'] ?? null),
            achievement_icon: self::normalizeNullableString($attributes['achievement_icon'] ?? null),
            achievement_icon_color: self::normalizeNullableString($attributes['achievement_icon_color'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            display_order: (int) ($attributes['display_order'] ?? 0),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
