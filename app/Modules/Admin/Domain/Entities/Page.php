<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Page
{
    private ?int $id;

    private ?string $code;

    private ?string $title;

    private ?string $slug;

    private ?string $content;

    private ?string $meta_title;

    private ?string $meta_description;

    private ?int $is_active;

    private ?int $is_system;

    private ?string $version;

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
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $meta_title,
        ?string $meta_description,
        ?int $is_active,
        ?int $is_system,
        ?string $version,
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
        $this->title = $title;
        $this->slug = $slug;
        $this->content = $content;
        $this->meta_title = $meta_title;
        $this->meta_description = $meta_description;
        $this->is_active = $is_active;
        $this->is_system = $is_system;
        $this->version = $version;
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
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $meta_title,
        ?string $meta_description,
        ?int $is_active,
        ?int $is_system,
        ?string $version,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $title,
            $slug,
            $content,
            $meta_title,
            $meta_description,
            $is_active,
            $is_system,
            $version,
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
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $meta_title,
        ?string $meta_description,
        ?int $is_active,
        ?int $is_system,
        ?string $version,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $title,
            $slug,
            $content,
            $meta_title,
            $meta_description,
            $is_active,
            $is_system,
            $version,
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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getMetaTitle(): ?string
    {
        return $this->meta_title;
    }

    public function getMetaDescription(): ?string
    {
        return $this->meta_description;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getIsSystem(): ?int
    {
        return $this->is_system;
    }

    public function getVersion(): ?string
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
