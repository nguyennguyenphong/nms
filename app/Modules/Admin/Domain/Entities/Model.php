<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a permissionable model registry entry.
 */
class Model extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $modelName;

    private string $tableName;

    private string $displayName;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $model_name,
        string $table_name,
        string $display_name,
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
        $this->modelName = $model_name;
        $this->tableName = $table_name;
        $this->displayName = $display_name;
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
        ?string $model_name,
        ?string $table_name,
        ?string $display_name,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($model_name ?? ''),
            (string) ($table_name ?? ''),
            (string) ($display_name ?? ''),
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
        ?string $model_name,
        ?string $table_name,
        ?string $display_name,
        ?bool $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($model_name ?? ''),
            (string) ($table_name ?? ''),
            (string) ($display_name ?? ''),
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
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            model_name: (string) ($attributes['model_name'] ?? ''),
            table_name: (string) ($attributes['table_name'] ?? ''),
            display_name: (string) ($attributes['display_name'] ?? ''),
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getModelName(): string
    {
        return $this->modelName;
    }

    public function getTableName(): string
    {
        return $this->tableName;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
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
