<?php

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use Illuminate\Support\Facades\Auth;

class UpdatePermissionModelUseCase
{
    protected PermissionModelService $service;

    public function __construct(PermissionModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): PermissionModelEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = PermissionModelEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            model_id: isset($data['model_id']) ? $data['model_id'] : $existing->getModelId(),
            permission_id: isset($data['permission_id']) ? $data['permission_id'] : $existing->getPermissionId(),
            record_id: isset($data['record_id']) ? $data['record_id'] : $existing->getRecordId(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
