<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;

class UpdatePermissionRoleUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionRoleService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PermissionRoleEntity
    {
        $existing = $this->service->findById($id);
        $entity = PermissionRoleEntity::update(
            id: $existing->getId(),
            roleId: isset($data['role_id']) ? (int) $data['role_id'] : $existing->getRoleId(),
            permissionId: isset($data['permission_id']) ? (int) $data['permission_id'] : $existing->getPermissionId(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
