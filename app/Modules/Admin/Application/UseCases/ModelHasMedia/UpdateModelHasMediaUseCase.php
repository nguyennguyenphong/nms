<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

class UpdateModelHasMediaUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelHasMediaService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): ModelHasMediaEntity
    {
        $existing = $this->service->findById($id);
        $entity = ModelHasMediaEntity::update(
            id: $existing->getId(),
            mediaId: isset($data['media_id']) ? (int) $data['media_id'] : $existing->getMediaId(),
            modelType: isset($data['model_type']) ? (string) $data['model_type'] : $existing->getModelType(),
            modelId: isset($data['model_id']) ? (int) $data['model_id'] : $existing->getModelId(),
            collectionName: isset($data['collection_name']) ? (string) $data['collection_name'] : $existing->getCollectionName(),
            name: isset($data['name']) ? (string) $data['name'] : $existing->getName(),
            orderColumn: isset($data['order_column']) ? (int) $data['order_column'] : $existing->getOrderColumn(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
