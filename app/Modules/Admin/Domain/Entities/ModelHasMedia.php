<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class ModelHasMedia
{
    private ?int $id;

    private ?int $media_id;

    private ?string $model_type;

    private ?int $model_id;

    private ?string $collection_name;

    private ?string $name;

    private ?int $order_column;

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
        ?int $media_id,
        ?string $model_type,
        ?int $model_id,
        ?string $collection_name,
        ?string $name,
        ?int $order_column,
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
        $this->media_id = $media_id;
        $this->model_type = $model_type;
        $this->model_id = $model_id;
        $this->collection_name = $collection_name;
        $this->name = $name;
        $this->order_column = $order_column;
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
        ?int $media_id,
        ?string $model_type,
        ?int $model_id,
        ?string $collection_name,
        ?string $name,
        ?int $order_column,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $media_id,
            $model_type,
            $model_id,
            $collection_name,
            $name,
            $order_column,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?int $media_id,
        ?string $model_type,
        ?int $model_id,
        ?string $collection_name,
        ?string $name,
        ?int $order_column,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $media_id,
            $model_type,
            $model_id,
            $collection_name,
            $name,
            $order_column,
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

    public function getMediaId(): ?int
    {
        return $this->media_id;
    }

    public function getModelType(): ?string
    {
        return $this->model_type;
    }

    public function getModelId(): ?int
    {
        return $this->model_id;
    }

    public function getCollectionName(): ?string
    {
        return $this->collection_name;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getOrderColumn(): ?int
    {
        return $this->order_column;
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
