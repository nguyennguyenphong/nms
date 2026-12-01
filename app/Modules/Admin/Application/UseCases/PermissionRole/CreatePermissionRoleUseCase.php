<?php

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;
use Illuminate\Support\Facades\Auth;

class CreatePermissionRoleUseCase
{
    protected PermissionRoleService $service;

    public function __construct(PermissionRoleService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PermissionRoleEntity
    {
        $entity = PermissionRoleEntity::create(
            role_id: isset($data['role_id']) ? $data['role_id'] : null,
            permission_id: isset($data['permission_id']) ? $data['permission_id'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
