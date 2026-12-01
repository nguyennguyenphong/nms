<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class RoleUser
{
    private ?int $id;

    private ?int $user_id;

    private ?int $role_id;

    private ?Carbon $assigned_at;

    private ?int $assigned_by;

    private ?Carbon $revoked_at;

    private ?int $revoked_by;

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
        ?int $user_id,
        ?int $role_id,
        ?Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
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
        $this->user_id = $user_id;
        $this->role_id = $role_id;
        $this->assigned_at = $assigned_at;
        $this->assigned_by = $assigned_by;
        $this->revoked_at = $revoked_at;
        $this->revoked_by = $revoked_by;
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
        ?int $user_id,
        ?int $role_id,
        ?Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $user_id,
            $role_id,
            $assigned_at,
            $assigned_by,
            $revoked_at,
            $revoked_by,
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
        ?int $user_id,
        ?int $role_id,
        ?Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $user_id,
            $role_id,
            $assigned_at,
            $assigned_by,
            $revoked_at,
            $revoked_by,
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

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getRoleId(): ?int
    {
        return $this->role_id;
    }

    public function getAssignedAt(): ?Carbon
    {
        return $this->assigned_at;
    }

    public function getAssignedBy(): ?int
    {
        return $this->assigned_by;
    }

    public function getRevokedAt(): ?Carbon
    {
        return $this->revoked_at;
    }

    public function getRevokedBy(): ?int
    {
        return $this->revoked_by;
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
