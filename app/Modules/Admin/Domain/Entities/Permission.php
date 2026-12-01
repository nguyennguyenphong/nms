<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Permission
{
    private ?int $id;


    private ?string $permission_name;

    private ?string $description;

    private ?string $resource;

    private ?string $action;

    private ?int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        ?string $permission_name,
        ?string $description,
        ?string $resource,
        ?string $action,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->permission_name = $permission_name;
        $this->description = $description;
        $this->resource = $resource;
        $this->action = $action;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    public static function create(
        ?string $permission_name,
        ?string $description,
        ?string $resource,
        ?string $action,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $permission_name,
            $description,
            $resource,
            $action,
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
        ?string $permission_name,
        ?string $description,
        ?string $resource,
        ?string $action,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $permission_name,
            $description,
            $resource,
            $action,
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

    public function getPermissionName(): ?string
    {
        return $this->permission_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getResource(): ?string
    {
        return $this->resource;
    }

    public function getAction(): ?string
    {
        return $this->action;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

}
