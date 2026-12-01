<?php

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;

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
