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
        string $keyName,
        ?string $value,
        string $type,
        string $groupName,
        ?string $description,
        bool $isEncrypted,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->keyName = $keyName;
        $this->value = $value;
        $this->type = $type;
        $this->groupName = $groupName;
        $this->description = $description;
        $this->isEncrypted = $isEncrypted;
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
        ?string $keyName,
        ?string $value,
        ?string $type,
        ?string $groupName,
        ?string $description,
        ?bool $isEncrypted,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($keyName ?? ''),
            $value,
            (string) ($type ?? ''),
            (string) ($groupName ?? ''),
            $description,
            (bool) ($isEncrypted ?? false),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $keyName,
        ?string $value,
        ?string $type,
        ?string $groupName,
        ?string $description,
        ?bool $isEncrypted,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($keyName ?? ''),
            $value,
            (string) ($type ?? ''),
            (string) ($groupName ?? ''),
            $description,
            (bool) ($isEncrypted ?? false),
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
            keyName: (string) ($attributes['key_name'] ?? ''),
            value: isset($attributes['value']) ? (string) $attributes['value'] : null,
            type: (string) ($attributes['type'] ?? ''),
            groupName: (string) ($attributes['group_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            isEncrypted: (bool) ($attributes['is_encrypted'] ?? false),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
