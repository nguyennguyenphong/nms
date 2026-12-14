<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

class CreateModelHasMediaUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelHasMediaService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ModelHasMediaEntity
    {
        $authId = $this->resolveAuthId();

        $entity = ModelHasMediaEntity::create(
            mediaId: isset($data['media_id']) ? (int) $data['media_id'] : null,
            modelType: isset($data['model_type']) ? (string) $data['model_type'] : null,
            modelId: isset($data['model_id']) ? (int) $data['model_id'] : null,
            collectionName: isset($data['collection_name']) ? (string) $data['collection_name'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            orderColumn: isset($data['order_column']) ? (int) $data['order_column'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
