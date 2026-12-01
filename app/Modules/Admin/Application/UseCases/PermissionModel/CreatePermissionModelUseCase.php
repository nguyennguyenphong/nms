<?php

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreatePermissionModelUseCase
{
    protected PermissionModelService $service;

    public function __construct(PermissionModelService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PermissionModelEntity
    {
        $entity = PermissionModelEntity::create(
            code: (string) Str::uuid7(),
            model_id: isset($data['model_id']) ? $data['model_id'] : null,
            permission_id: isset($data['permission_id']) ? $data['permission_id'] : null,
            record_id: isset($data['record_id']) ? $data['record_id'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
