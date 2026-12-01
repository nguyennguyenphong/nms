<?php

namespace App\Modules\Admin\Application\UseCases\PermissionRole;

use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Domain\Entities\PermissionRole as PermissionRoleEntity;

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
