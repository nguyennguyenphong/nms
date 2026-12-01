<?php

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;
use Illuminate\Support\Facades\Auth;

class UpdateModelUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): ModelEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = ModelEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            model_name: isset($data['model_name']) ? $data['model_name'] : $existing->getModelName(),
            table_name: isset($data['table_name']) ? $data['table_name'] : $existing->getTableName(),
            display_name: isset($data['display_name']) ? $data['display_name'] : $existing->getDisplayName(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
