<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a user-role assignment.
 */
class RoleUser extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private int $userId;

    private int $roleId;

    private Carbon $assignedAt;

    private ?int $assignedBy;

    private ?Carbon $revokedAt;

    private ?int $revokedBy;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $user_id,
        int $role_id,
        Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
        bool $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->roleId = $role_id;
        $this->assignedAt = $assigned_at;
        $this->assignedBy = $assigned_by;
        $this->revokedAt = $revoked_at;
        $this->revokedBy = $revoked_by;
        $this->isActive = $is_active;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?int $user_id,
        ?int $role_id,
        ?Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (int) ($user_id ?? 0),
            (int) ($role_id ?? 0),
            $assigned_at ?? Carbon::now(),
            $assigned_by,
            $revoked_at,
            $revoked_by,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $user_id,
        ?int $role_id,
        ?Carbon $assigned_at,
        ?int $assigned_by,
        ?Carbon $revoked_at,
        ?int $revoked_by,
        ?bool $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (int) ($user_id ?? 0),
            (int) ($role_id ?? 0),
            $assigned_at ?? Carbon::now(),
            $assigned_by,
            $revoked_at,
            $revoked_by,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            user_id: (int) ($attributes['user_id'] ?? 0),
            role_id: (int) ($attributes['role_id'] ?? 0),
            assigned_at: self::parseNullableCarbon($attributes['assigned_at'] ?? null) ?? Carbon::now(),
            assigned_by: self::parseNullableInt($attributes['assigned_by'] ?? null),
            revoked_at: self::parseNullableCarbon($attributes['revoked_at'] ?? null),
            revoked_by: self::parseNullableInt($attributes['revoked_by'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getRoleId(): int
    {
        return $this->roleId;
    }

    public function getAssignedAt(): Carbon
    {
        return $this->assignedAt;
    }

    public function getAssignedBy(): ?int
    {
        return $this->assignedBy;
    }

    public function getRevokedAt(): ?Carbon
    {
        return $this->revokedAt;
    }

    public function getRevokedBy(): ?int
    {
        return $this->revokedBy;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
