<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Role;

use App\Modules\Admin\Application\Contracts\Repositories\RoleRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;

class RoleService extends BaseService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {}

    public function getList()
    {
        return $this->roleRepository->paginate();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(int $id, array $data)
    {
        $role = $this->roleRepository->findById($id);

        if (! $role) {
            throw new NotFoundException('Permission not found.');
        }

        $updatedEntity = RoleEntity::update(
            id: $role->getId(),
            role_name: $data['role_name'] ?? $role->getRoleName(),
            description: $data['description'] ?? $role->getDescription(),
            is_system: $data['is_system'] ?? $role->getIsSystem(),
            is_active: $data['is_active'] ?? $role->getIsActive(),
            updated_by: $data['updated_by'] ?? null
        );

        return $this->roleRepository->update($updatedEntity);
    }

    /**
     * Assign permissions to a role.
     *
     * @param  array<int, int>  $permissionIds
     */
    public function assignPermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->roleRepository->findById($roleId);

        if (! $role) {
            throw new NotFoundException('Role not found.');
        }

        $this->roleRepository->syncPermissions($roleId, $permissionIds);
    }

    public function getRoleWithPermissions(int $roleId)
    {
        return $this->roleRepository->findById($roleId);
    }
}
