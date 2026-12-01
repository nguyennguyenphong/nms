<?php

namespace App\Modules\Admin\Presentation\ViewModels\ModelHasMedia;

class ModelHasMediaViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $media_id,
        public readonly ?string $model_type,
        public readonly ?int $model_id,
        public readonly ?string $collection_name,
        public readonly ?string $name,
        public readonly ?int $order_column,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            media_id: $entity->getMediaId(),
            model_type: $entity->getModelType(),
            model_id: $entity->getModelId(),
            collection_name: $entity->getCollectionName(),
            name: $entity->getName(),
            order_column: $entity->getOrderColumn(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
