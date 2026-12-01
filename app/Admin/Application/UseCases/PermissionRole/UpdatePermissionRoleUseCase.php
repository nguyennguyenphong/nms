<?php

namespace App\Admin\Application\UseCases\PermissionRole;

use App\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;
use App\Admin\Services\PermissionRole\PermissionRoleService;
use Illuminate\Support\Facades\Auth;

class UpdatePermissionRoleUseCase
{
    protected PermissionRoleService $service;

    public function __construct(PermissionRoleService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): PermissionRoleEntity
    {
        $existing = $this->service->findById($id);
        $entity = PermissionRoleEntity::update(
            id: $existing->getId(),
            role_id: isset($data['role_id']) ? $data['role_id'] : $existing->getRoleId(),
            permission_id: isset($data['permission_id']) ? $data['permission_id'] : $existing->getPermissionId(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
