<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Role
{
    private ?int $id;


    private ?string $role_name;

    private ?string $description;

    private ?int $is_system;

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
        ?string $role_name,
        ?string $description,
        ?int $is_system,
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
        $this->role_name = $role_name;
        $this->description = $description;
        $this->is_system = $is_system;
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
        ?string $role_name,
        ?string $description,
        ?int $is_system,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $role_name,
            $description,
            $is_system,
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
        ?string $role_name,
        ?string $description,
        ?int $is_system,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $role_name,
            $description,
            $is_system,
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

    public function getRoleName(): ?string
    {
        return $this->role_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsSystem(): ?int
    {
        return $this->is_system;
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
