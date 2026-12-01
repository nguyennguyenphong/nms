<?php

namespace App\Admin\Application\UseCases\Role;

use App\Admin\Services\Role\RoleService;

class DeleteRoleUseCase
{
    protected RoleService $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
