<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Setting
{
    private ?int $id;

    private ?string $key_name;

    private ?string $value;

    private ?string $type;

    private ?string $group_name;

    private ?string $description;

    private ?int $is_encrypted;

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
        ?string $key_name,
        ?string $value,
        ?string $type,
        ?string $group_name,
        ?string $description,
        ?int $is_encrypted,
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
        $this->key_name = $key_name;
        $this->value = $value;
        $this->type = $type;
        $this->group_name = $group_name;
        $this->description = $description;
        $this->is_encrypted = $is_encrypted;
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
        ?string $key_name,
        ?string $value,
        ?string $type,
        ?string $group_name,
        ?string $description,
        ?int $is_encrypted,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $key_name,
            $value,
            $type,
            $group_name,
            $description,
            $is_encrypted,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $key_name,
        ?string $value,
        ?string $type,
        ?string $group_name,
        ?string $description,
        ?int $is_encrypted,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $key_name,
            $value,
            $type,
            $group_name,
            $description,
            $is_encrypted,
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

    public function getKeyName(): ?string
    {
        return $this->key_name;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getGroupName(): ?string
    {
        return $this->group_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsEncrypted(): ?int
    {
        return $this->is_encrypted;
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
