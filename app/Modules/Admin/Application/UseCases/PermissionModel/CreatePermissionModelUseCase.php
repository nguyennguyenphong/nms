<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

class CreatePermissionModelUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionModelService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PermissionModelEntity
    {
        $authId = $this->resolveAuthId();

        $entity = PermissionModelEntity::create(
            modelId: isset($data['model_id']) ? (int) $data['model_id'] : null,
            permissionId: isset($data['permission_id']) ? (int) $data['permission_id'] : null,
            recordId: isset($data['record_id']) ? (int) $data['record_id'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
