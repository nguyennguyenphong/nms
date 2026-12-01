<?php

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use Illuminate\Support\Facades\Auth;

class UpdateModelHasMediaUseCase
{
    protected ModelHasMediaService $service;

    public function __construct(ModelHasMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): ModelHasMediaEntity
    {
        $existing = $this->service->findById($id);
        $entity = ModelHasMediaEntity::update(
            id: $existing->getId(),
            media_id: isset($data['media_id']) ? $data['media_id'] : $existing->getMediaId(),
            model_type: isset($data['model_type']) ? $data['model_type'] : $existing->getModelType(),
            model_id: isset($data['model_id']) ? $data['model_id'] : $existing->getModelId(),
            collection_name: isset($data['collection_name']) ? $data['collection_name'] : $existing->getCollectionName(),
            name: isset($data['name']) ? $data['name'] : $existing->getName(),
            order_column: isset($data['order_column']) ? $data['order_column'] : $existing->getOrderColumn(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
