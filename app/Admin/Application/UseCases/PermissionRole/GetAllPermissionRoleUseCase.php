<?php

namespace App\Admin\Application\UseCases\PermissionRole;

use App\Admin\Domain\Entities\PermissionRole;
use App\Admin\Services\PermissionRole\PermissionRoleService;

class GetAllPermissionRoleUseCase
{
    protected PermissionRoleService $service;

    public function __construct(PermissionRoleService $service)
    {
        $this->service = $service;
    }

    /** @return PermissionRole[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
