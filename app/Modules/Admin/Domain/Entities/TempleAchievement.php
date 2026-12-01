<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleAchievement
{
    private ?int $id;

    private ?string $code;

    private ?string $achievement_name;

    private ?string $achievement_image;

    private ?string $achievement_icon;

    private ?string $achievement_icon_color;

    private ?int $is_active;

    private ?int $display_order;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        ?int $is_active,
        ?int $display_order,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->achievement_name = $achievement_name;
        $this->achievement_image = $achievement_image;
        $this->achievement_icon = $achievement_icon;
        $this->achievement_icon_color = $achievement_icon_color;
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        ?int $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $achievement_name,
            $achievement_image,
            $achievement_icon,
            $achievement_icon_color,
            $is_active,
            $display_order,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $achievement_name,
        ?string $achievement_image,
        ?string $achievement_icon,
        ?string $achievement_icon_color,
        ?int $is_active,
        ?int $display_order,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $achievement_name,
            $achievement_image,
            $achievement_icon,
            $achievement_icon_color,
            $is_active,
            $display_order,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getAchievementName(): ?string
    {
        return $this->achievement_name;
    }

    public function getAchievementImage(): ?string
    {
        return $this->achievement_image;
    }

    public function getAchievementIcon(): ?string
    {
        return $this->achievement_icon;
    }

    public function getAchievementIconColor(): ?string
    {
        return $this->achievement_icon_color;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->display_order;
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
