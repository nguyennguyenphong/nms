<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class PermissionModel
{
    private ?int $id;


    private ?int $model_id;

    private ?int $permission_id;

    private ?int $record_id;

    private ?int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        ?int $model_id,
        ?int $permission_id,
        ?int $record_id,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->model_id = $model_id;
        $this->permission_id = $permission_id;
        $this->record_id = $record_id;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    public static function create(
        ?int $model_id,
        ?int $permission_id,
        ?int $record_id,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $model_id,
            $permission_id,
            $record_id,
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
        ?int $model_id,
        ?int $permission_id,
        ?int $record_id,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $model_id,
            $permission_id,
            $record_id,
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

    public function getModelId(): ?int
    {
        return $this->model_id;
    }

    public function getPermissionId(): ?int
    {
        return $this->permission_id;
    }

    public function getRecordId(): ?int
    {
        return $this->record_id;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

}
