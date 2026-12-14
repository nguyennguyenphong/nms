<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;

class CreatePermissionRoleUseCase extends BaseUseCase
{
    public function __construct(
        protected PermissionRoleService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PermissionRoleEntity
    {
        $authId = $this->resolveAuthId();

        $entity = PermissionRoleEntity::create(
            roleId: isset($data['role_id']) ? (int) $data['role_id'] : null,
            permissionId: isset($data['permission_id']) ? (int) $data['permission_id'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
