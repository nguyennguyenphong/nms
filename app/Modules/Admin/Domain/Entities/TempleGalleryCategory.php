<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

/**
 * Domain entity representing a temple gallery category.
 */
class TempleGalleryCategory
{
    private ?int $id;

    private ?string $code;

    private ?int $parent_id;

    private ?string $parent_name;

    private ?string $slug;

    private ?string $gallery_category_name;

    private ?string $description;

    private ?string $cover_image;

    private ?int $is_active;

    private ?int $display_order;

    private int $depth_level;

    private int $version;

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
        ?int $parent_id,
        ?string $slug,
        ?string $gallery_category_name,
        ?string $description = null,
        ?string $cover_image = null,
        ?int $is_active = 1,
        ?int $display_order = 1,
        int $depth_level = 1,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $parent_name = null,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->parent_id = $parent_id;
        $this->slug = $slug;
        $this->gallery_category_name = $gallery_category_name;
        $this->description = $description;
        $this->cover_image = $cover_image;
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->depth_level = $depth_level;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->parent_name = $parent_name;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?int $parent_id,
        ?string $slug,
        string $gallery_category_name,
        ?string $description = null,
        ?string $cover_image = null,
        int $display_order = 1,
        int $is_active = 1,
        int $depth_level = 1,
        ?int $created_by = null,
        ?int $updated_by = null
    ): self {
        return new self(
            id: null,
            code: $code,
            parent_id: $parent_id,
            slug: $slug,
            gallery_category_name: $gallery_category_name,
            description: $description,
            cover_image: $cover_image,
            is_active: $is_active,
            display_order: $display_order,
            depth_level: $depth_level,
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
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

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getParentName(): ?string
    {
        return $this->parent_name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getGalleryCategoryName(): ?string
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

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): ?int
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
