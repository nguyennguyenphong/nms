<?php

namespace App\Modules\Admin\Application\Services\Permission;

use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\PermissionRepositoryInterface;

class PermissionService
{
    public function __construct(
        protected PermissionRepositoryInterface $permissionRepositoryInterface
    ) {}

    public function paginate(int $perPage = 10)
    {
        return $this->permissionRepositoryInterface->paginate($perPage);
    }

    public function getList()
    {
        return $this->permissionRepositoryInterface->getAll();
    }

    public function update(int $id, array $data)
    {
        $permission = $this->permissionRepositoryInterface->findById($id);

        if (! $permission) {
            throw new NotFoundException('Permission not found.');
        }

        $updatedEntity = PermissionEntity::update(
            id: $id,
            code: $data['code'] ?? $permission->getCode(),
            permission_name: $data['permission_name'] ?? $permission->getPermissionName(),
            description: $data['description'] ?? $permission->getDescription(),
            resource: $data['resource'] ?? $permission->getResource(),
            action: $data['action'] ?? $permission->getAction(),
            is_active: $data['is_active'] ?? $permission->getIsActive(),
            updated_by: $data['updated_by'] ?? null
        );

        return $this->permissionRepositoryInterface->update($updatedEntity);
    }
}
