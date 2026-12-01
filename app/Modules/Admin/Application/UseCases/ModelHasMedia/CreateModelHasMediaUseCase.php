<?php

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use Illuminate\Support\Facades\Auth;

class CreateModelHasMediaUseCase
{
    protected ModelHasMediaService $service;

    public function __construct(ModelHasMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ModelHasMediaEntity
    {
        $entity = ModelHasMediaEntity::create(
            media_id: isset($data['media_id']) ? $data['media_id'] : null,
            model_type: isset($data['model_type']) ? $data['model_type'] : null,
            model_id: isset($data['model_id']) ? $data['model_id'] : null,
            collection_name: isset($data['collection_name']) ? $data['collection_name'] : null,
            name: isset($data['name']) ? $data['name'] : null,
            order_column: isset($data['order_column']) ? $data['order_column'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
