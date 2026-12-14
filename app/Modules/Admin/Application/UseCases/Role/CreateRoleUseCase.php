<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

class CreateRoleUseCase extends BaseUseCase
{
    public function __construct(protected RoleService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): RoleEntity
    {
        $authId = $this->resolveAuthId();

        $entity = RoleEntity::create(
            roleName: isset($data['role_name']) ? (string) $data['role_name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            isSystem: isset($data['is_system']) ? (bool) $data['is_system'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
