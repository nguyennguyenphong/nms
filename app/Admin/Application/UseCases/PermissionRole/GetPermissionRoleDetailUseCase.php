<?php

namespace App\Admin\Application\UseCases\PermissionRole;

use App\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;
use App\Admin\Services\PermissionRole\PermissionRoleService;

class GetPermissionRoleDetailUseCase
{
    protected PermissionRoleService $service;

    public function __construct(PermissionRoleService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): PermissionRoleEntity
    {
        return $this->service->findById($id);
    }
}
