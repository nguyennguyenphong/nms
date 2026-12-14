<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

class UpdatePermissionModelUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionModelService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PermissionModelEntity
    {
        $existing = $this->service->findById($id);
        $entity = PermissionModelEntity::update(
            id: $existing->getId(),
            modelId: isset($data['model_id']) ? (int) $data['model_id'] : $existing->getModelId(),
            permissionId: isset($data['permission_id']) ? (int) $data['permission_id'] : $existing->getPermissionId(),
            recordId: isset($data['record_id']) ? (int) $data['record_id'] : $existing->getRecordId(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
