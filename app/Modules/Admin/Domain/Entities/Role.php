<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a role.
 */
class Role extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $roleName;

    private ?string $description;

    private bool $isSystem;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $roleName,
        ?string $description,
        bool $isSystem,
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
        $this->roleName = $roleName;
        $this->description = $description;
        $this->isSystem = $isSystem;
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
        ?string $roleName,
        ?string $description,
        ?bool $isSystem,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($roleName ?? ''),
            $description,
            (bool) ($isSystem ?? false),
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
        ?string $roleName,
        ?string $description,
        ?bool $isSystem,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($roleName ?? ''),
            $description,
            (bool) ($isSystem ?? false),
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
            roleName: (string) ($attributes['role_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            isSystem: (bool) ($attributes['is_system'] ?? false),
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

    public function getRoleName(): string
    {
        return $this->roleName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsSystem(): bool
    {
        return $this->isSystem;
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
