<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a permission-to-model assignment.
 */
class PermissionModel extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private int $modelId;

    private int $permissionId;

    private ?int $recordId;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $modelId,
        int $permissionId,
        ?int $recordId,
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
        $this->modelId = $modelId;
        $this->permissionId = $permissionId;
        $this->recordId = $recordId;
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
        ?int $modelId,
        ?int $permissionId,
        ?int $recordId,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($modelId ?? 0),
            (int) ($permissionId ?? 0),
            $recordId,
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
        ?int $modelId,
        ?int $permissionId,
        ?int $recordId,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($modelId ?? 0),
            (int) ($permissionId ?? 0),
            $recordId,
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
            modelId: (int) ($attributes['model_id'] ?? 0),
            permissionId: (int) ($attributes['permission_id'] ?? 0),
            recordId: self::parseNullableInt($attributes['record_id'] ?? null),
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

    public function getModelId(): int
    {
        return $this->modelId;
    }

    public function getPermissionId(): int
    {
        return $this->permissionId;
    }

    public function getRecordId(): ?int
    {
        return $this->recordId;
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
