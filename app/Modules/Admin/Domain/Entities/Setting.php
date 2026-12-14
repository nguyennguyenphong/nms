<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a system setting.
 */
class Setting extends BaseEntity
{
    use HasAuditMetadata;

    private string $keyName;

    private ?string $value;

    private string $type;

    private string $groupName;

    private ?string $description;

    private bool $isEncrypted;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $key_name,
        ?string $value,
        string $type,
        string $group_name,
        ?string $description,
        bool $is_encrypted,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->keyName = $key_name;
        $this->value = $value;
        $this->type = $type;
        $this->groupName = $group_name;
        $this->description = $description;
        $this->isEncrypted = $is_encrypted;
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
        ?string $key_name,
        ?string $value,
        ?string $type,
        ?string $group_name,
        ?string $description,
        ?bool $is_encrypted,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($key_name ?? ''),
            $value,
            (string) ($type ?? ''),
            (string) ($group_name ?? ''),
            $description,
            (bool) ($is_encrypted ?? false),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $key_name,
        ?string $value,
        ?string $type,
        ?string $group_name,
        ?string $description,
        ?bool $is_encrypted,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($key_name ?? ''),
            $value,
            (string) ($type ?? ''),
            (string) ($group_name ?? ''),
            $description,
            (bool) ($is_encrypted ?? false),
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
            key_name: (string) ($attributes['key_name'] ?? ''),
            value: isset($attributes['value']) ? (string) $attributes['value'] : null,
            type: (string) ($attributes['type'] ?? ''),
            group_name: (string) ($attributes['group_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            is_encrypted: (bool) ($attributes['is_encrypted'] ?? false),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getKeyName(): string
    {
        return $this->keyName;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getGroupName(): string
    {
        return $this->groupName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsEncrypted(): bool
    {
        return $this->isEncrypted;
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
