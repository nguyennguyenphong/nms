<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

class UpdateRoleUseCase extends BaseUseCase
{
    public function __construct(protected RoleService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): RoleEntity
    {
        $existing = $this->service->findById($id);
        $entity = RoleEntity::update(
            id: $existing->getId(),
            roleName: isset($data['role_name']) ? (string) $data['role_name'] : $existing->getRoleName(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : $existing->getIsSystem(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
