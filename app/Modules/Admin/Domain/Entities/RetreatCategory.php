<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class RetreatCategory
{
    private ?int $id;

    private ?string $code;

    private ?string $retreat_category_name;

    private ?int $display_order;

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

    private ?string $slug;

    private int $version;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $retreat_category_name,
        ?int $display_order,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        ?string $slug = null,
        int $version = 1
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->retreat_category_name = $retreat_category_name;
        $this->display_order = $display_order;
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
        $this->slug = $slug;
        $this->version = $version;
    }

    public static function create(
        ?string $code,
        ?string $retreat_category_name,
        ?int $display_order,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by,
        ?string $slug = null
    ): self {
        return new self(
            0,
            $code,
            $retreat_category_name,
            $display_order,
            $is_active,
            null,
            null,
            null,
            $created_by,
            $updated_by,
            null,
            null,
            null,
            null,
            $slug,
            1
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $retreat_category_name,
        ?int $display_order,
        ?int $is_active,
        ?int $updated_by,
        ?string $slug = null,
        int $version = 1
    ): self {
        return new self(
            $id,
            $code,
            $retreat_category_name,
            $display_order,
            $is_active,
            null,
            null,
            null,
            null,
            $updated_by,
            null,
            null,
            null,
            null,
            $slug,
            $version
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

    public function getRetreatCategoryName(): ?string
    {
        return $this->retreat_category_name;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->display_order;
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
