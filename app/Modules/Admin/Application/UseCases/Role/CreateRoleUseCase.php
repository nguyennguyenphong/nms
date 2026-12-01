<?php

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateRoleUseCase
{
    protected RoleService $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): RoleEntity
    {
        $entity = RoleEntity::create(
            code: (string) Str::uuid7(),
            role_name: isset($data['role_name']) ? $data['role_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            is_system: isset($data['is_system']) ? $data['is_system'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
