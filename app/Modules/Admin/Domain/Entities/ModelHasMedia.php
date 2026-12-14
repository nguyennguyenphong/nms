<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a model-to-media attachment pivot.
 */
class ModelHasMedia extends BaseEntity
{
    use HasAuditMetadata;

    private int $mediaId;

    private string $modelType;

    private int $modelId;

    private string $collectionName;

    private ?string $name;

    private int $orderColumn;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $media_id,
        string $model_type,
        int $model_id,
        string $collection_name,
        ?string $name,
        int $order_column,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->mediaId = $media_id;
        $this->modelType = $model_type;
        $this->modelId = $model_id;
        $this->collectionName = $collection_name;
        $this->name = $name;
        $this->orderColumn = $order_column;
        $this->audit = new AuditMetadata(
            deletedAt: null,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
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
            (int) ($media_id ?? 0),
            (string) ($model_type ?? ''),
            (int) ($model_id ?? 0),
            (string) ($collection_name ?? ''),
            $name,
            (int) ($order_column ?? 0),
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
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
            (int) ($media_id ?? 0),
            (string) ($model_type ?? ''),
            (int) ($model_id ?? 0),
            (string) ($collection_name ?? ''),
            $name,
            (int) ($order_column ?? 0),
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
            media_id: (int) ($attributes['media_id'] ?? 0),
            model_type: (string) ($attributes['model_type'] ?? ''),
            model_id: (int) ($attributes['model_id'] ?? 0),
            collection_name: (string) ($attributes['collection_name'] ?? ''),
            name: isset($attributes['name']) ? (string) $attributes['name'] : null,
            order_column: (int) ($attributes['order_column'] ?? 0),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getMediaId(): int
    {
        return $this->mediaId;
    }

    public function getModelType(): string
    {
        return $this->modelType;
    }

    public function getModelId(): int
    {
        return $this->modelId;
    }

    public function getCollectionName(): string
    {
        return $this->collectionName;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getOrderColumn(): int
    {
        return $this->orderColumn;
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
