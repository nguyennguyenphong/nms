<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing an authorization permission.
 */
class Permission extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $permissionName;

    private ?string $description;

    private string $resource;

    private string $action;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $permissionName,
        ?string $description,
        string $resource,
        string $action,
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
        $this->permissionName = $permissionName;
        $this->description = $description;
        $this->resource = $resource;
        $this->action = $action;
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
        ?string $permissionName,
        ?string $description,
        ?string $resource,
        ?string $action,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($permissionName ?? ''),
            $description,
            (string) ($resource ?? ''),
            (string) ($action ?? ''),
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
        ?string $permissionName,
        ?string $description,
        ?string $resource,
        ?string $action,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($permissionName ?? ''),
            $description,
            (string) ($resource ?? ''),
            (string) ($action ?? ''),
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
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            permissionName: (string) ($attributes['permission_name'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            resource: (string) ($attributes['resource'] ?? ''),
            action: (string) ($attributes['action'] ?? ''),
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getPermissionName(): string
    {
        return $this->permissionName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getResource(): string
    {
        return $this->resource;
    }

    public function getAction(): string
    {
        return $this->action;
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
