<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleNotificationCategory
{
    private ?int $id;

    private ?string $code;

    private ?int $parent_id;

    private string $notification_category_name;

    private ?string $slug;

    private ?string $icon;

    private ?string $description;

    private ?int $display_order;

    private int $version;

    private ?int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?string $created_by;

    private ?string $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $created_code;

    private ?string $updated_code;

    private ?string $parent_name;

    public function __construct(
        ?int $id,
        ?string $code,
        ?int $parent_id,
        ?string $notification_category_name,
        ?string $slug,
        ?string $icon,
        ?string $description,
        ?int $display_order,
        int $version,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?string $created_by,
        ?string $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $created_code = null,
        ?string $updated_code = null,
        ?string $parent_name = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->parent_id = $parent_id;
        $this->notification_category_name = $notification_category_name;
        $this->slug = $slug;
        $this->icon = $icon;
        $this->description = $description;
        $this->display_order = $display_order;
        $this->version = $version;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->created_code = $created_code;
        $this->updated_code = $updated_code;
        $this->parent_name = $parent_name;
    }

    /**
     * Create a new entity instance for creation.
     */
    public static function create(
        ?string $code,
        ?int $parent_id,
        ?string $notification_category_name,
        ?string $slug,
        ?string $icon,
        ?string $description,
        ?int $display_order,
        ?int $is_active,
        ?string $created_by,
        ?string $updated_by,
        int $version = 1,
    ): self {
        return new self(
            id: null,
            code: $code,
            parent_id: $parent_id,
            notification_category_name: $notification_category_name,
            slug: $slug,
            icon: $icon,
            description: $description,
            display_order: $display_order,
            version: $version,
            is_active: $is_active,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    /**
     * Create an updated entity instance.
     */
    public static function update(
        ?int $id,
        ?string $code,
        ?int $parent_id,
        ?string $notification_category_name,
        ?string $slug,
        ?string $icon,
        ?string $description,
        ?int $display_order,
        ?int $is_active,
        ?string $updated_by,
        int $version = 1
    ): self {
        return new self(
            id: $id,
            code: $code,
            parent_id: $parent_id,
            notification_category_name: $notification_category_name,
            slug: $slug,
            icon: $icon,
            description: $description,
            display_order: $display_order,
            version: $version,
            is_active: $is_active,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getNotificationCategoryName(): ?string
    {
        return $this->notification_category_name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->display_order;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDeletedAt(): ?string
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?string
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?string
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    public function getParentName(): ?string
    {
        return $this->parent_name;
    }
}
