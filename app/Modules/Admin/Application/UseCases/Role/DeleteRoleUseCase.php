<?php

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;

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
