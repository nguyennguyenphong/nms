<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleHero
{
    private ?int $id;

    private ?string $code;

    private ?int $menu_id;

    private ?int $display_type;

    private ?string $title;

    private ?string $description;

    private ?string $background_image;

    private ?string $background_color;

    private ?string $text_color;

    private ?string $source_type;

    private ?int $source_limit;

    private ?int $is_active;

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
        ?int $menu_id,
        ?int $display_type,
        ?string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        ?int $is_active,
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
        $this->menu_id = $menu_id;
        $this->display_type = $display_type;
        $this->title = $title;
        $this->description = $description;
        $this->background_image = $background_image;
        $this->background_color = $background_color;
        $this->text_color = $text_color;
        $this->source_type = $source_type;
        $this->source_limit = $source_limit;
        $this->is_active = $is_active;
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
        ?int $menu_id,
        ?int $display_type,
        ?string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $menu_id,
            $display_type,
            $title,
            $description,
            $background_image,
            $background_color,
            $text_color,
            $source_type,
            $source_limit,
            $is_active,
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
        ?int $menu_id,
        ?int $display_type,
        ?string $title,
        ?string $description,
        ?string $background_image,
        ?string $background_color,
        ?string $text_color,
        ?string $source_type,
        ?int $source_limit,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $menu_id,
            $display_type,
            $title,
            $description,
            $background_image,
            $background_color,
            $text_color,
            $source_type,
            $source_limit,
            $is_active,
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

    public function getMenuId(): ?int
    {
        return $this->menu_id;
    }

    public function getDisplayType(): ?int
    {
        return $this->display_type;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBackgroundImage(): ?string
    {
        return $this->background_image;
    }

    public function getBackgroundColor(): ?string
    {
        return $this->background_color;
    }

    public function getTextColor(): ?string
    {
        return $this->text_color;
    }

    public function getSourceType(): ?string
    {
        return $this->source_type;
    }

    public function getSourceLimit(): ?int
    {
        return $this->source_limit;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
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
