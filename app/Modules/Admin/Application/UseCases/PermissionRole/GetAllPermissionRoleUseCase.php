<?php

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Domain\Entities\PermissionRole;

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
