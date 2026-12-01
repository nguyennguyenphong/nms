<?php

namespace App\Admin\Application\UseCases\PermissionRole;

use App\Admin\Services\PermissionRole\PermissionRoleService;

class DeletePermissionRoleUseCase
{
    protected PermissionRoleService $service;

    public function __construct(PermissionRoleService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
