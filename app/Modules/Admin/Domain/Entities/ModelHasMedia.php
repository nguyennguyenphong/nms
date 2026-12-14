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
        int $mediaId,
        string $modelType,
        int $modelId,
        string $collectionName,
        ?string $name,
        int $orderColumn,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->mediaId = $mediaId;
        $this->modelType = $modelType;
        $this->modelId = $modelId;
        $this->collectionName = $collectionName;
        $this->name = $name;
        $this->orderColumn = $orderColumn;
        $this->audit = new AuditMetadata(
            deletedAt: null,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?int $mediaId,
        ?string $modelType,
        ?int $modelId,
        ?string $collectionName,
        ?string $name,
        ?int $orderColumn,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($mediaId ?? 0),
            (string) ($modelType ?? ''),
            (int) ($modelId ?? 0),
            (string) ($collectionName ?? ''),
            $name,
            (int) ($orderColumn ?? 0),
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $mediaId,
        ?string $modelType,
        ?int $modelId,
        ?string $collectionName,
        ?string $name,
        ?int $orderColumn,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($mediaId ?? 0),
            (string) ($modelType ?? ''),
            (int) ($modelId ?? 0),
            (string) ($collectionName ?? ''),
            $name,
            (int) ($orderColumn ?? 0),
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
            mediaId: (int) ($attributes['media_id'] ?? 0),
            modelType: (string) ($attributes['model_type'] ?? ''),
            modelId: (int) ($attributes['model_id'] ?? 0),
            collectionName: (string) ($attributes['collection_name'] ?? ''),
            name: isset($attributes['name']) ? (string) $attributes['name'] : null,
            orderColumn: (int) ($attributes['order_column'] ?? 0),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
