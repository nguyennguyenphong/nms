<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\ModelHasMedia;

use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ModelHasMediaViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $mediaId,
        public readonly string $modelType,
        public readonly int $modelId,
        public readonly string $collectionName,
        public readonly ?string $name,
        public readonly int $orderColumn,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(ModelHasMediaEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            mediaId: $entity->getMediaId(),
            modelType: $entity->getModelType(),
            modelId: $entity->getModelId(),
            collectionName: $entity->getCollectionName(),
            name: $entity->getName(),
            orderColumn: $entity->getOrderColumn(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'media_id' => $this->mediaId,
            'model_type' => $this->modelType,
            'model_id' => $this->modelId,
            'collection_name' => $this->collectionName,
            'name' => $this->name,
            'order_column' => $this->orderColumn,
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
