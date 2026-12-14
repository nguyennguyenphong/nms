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
        int $userId,
        int $roleId,
        Carbon $assignedAt,
        ?int $assignedBy,
        ?Carbon $revokedAt,
        ?int $revokedBy,
        bool $isActive,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->roleId = $roleId;
        $this->assignedAt = $assignedAt;
        $this->assignedBy = $assignedBy;
        $this->revokedAt = $revokedAt;
        $this->revokedBy = $revokedBy;
        $this->isActive = $isActive;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?int $userId,
        ?int $roleId,
        ?Carbon $assignedAt,
        ?int $assignedBy,
        ?Carbon $revokedAt,
        ?int $revokedBy,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($userId ?? 0),
            (int) ($roleId ?? 0),
            $assignedAt ?? Carbon::now(),
            $assignedBy,
            $revokedAt,
            $revokedBy,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $userId,
        ?int $roleId,
        ?Carbon $assignedAt,
        ?int $assignedBy,
        ?Carbon $revokedAt,
        ?int $revokedBy,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($userId ?? 0),
            (int) ($roleId ?? 0),
            $assignedAt ?? Carbon::now(),
            $assignedBy,
            $revokedAt,
            $revokedBy,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            null,
            $updatedBy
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
            userId: (int) ($attributes['user_id'] ?? 0),
            roleId: (int) ($attributes['role_id'] ?? 0),
            assignedAt: self::parseNullableCarbon($attributes['assigned_at'] ?? null) ?? Carbon::now(),
            assignedBy: self::parseNullableInt($attributes['assigned_by'] ?? null),
            revokedAt: self::parseNullableCarbon($attributes['revoked_at'] ?? null),
            revokedBy: self::parseNullableInt($attributes['revoked_by'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
