<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class MediaFolder
{
    private ?int $id;


    private ?int $parent_id;

    private ?string $name;

    private ?string $slug;

    private ?string $path;

    private ?string $description;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        ?int $parent_id,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->parent_id = $parent_id;
        $this->name = $name;
        $this->slug = $slug;
        $this->path = $path;
        $this->description = $description;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    public static function create(
        ?int $parent_id,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $parent_id,
            $name,
            $slug,
            $path,
            $description,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?int $parent_id,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $parent_id,
            $name,
            $slug,
            $path,
            $description,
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

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function getDescription(): ?string
    {
        return $this->description;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

}
