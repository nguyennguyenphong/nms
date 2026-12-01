<?php

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;
use Illuminate\Support\Facades\Auth;

class CreatePermissionsUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PermissionEntity
    {
        $entity = PermissionEntity::create(
            permission_name: isset($data['permission_name']) ? $data['permission_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            resource: isset($data['resource']) ? $data['resource'] : null,
            action: isset($data['action']) ? $data['action'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
