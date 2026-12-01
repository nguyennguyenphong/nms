<?php

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use Illuminate\Support\Facades\Auth;

class UpdateRoleUseCase
{
    protected RoleService $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): RoleEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = RoleEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            role_name: isset($data['role_name']) ? $data['role_name'] : $existing->getRoleName(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            is_system: isset($data['is_system']) ? $data['is_system'] : $existing->getIsSystem(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
