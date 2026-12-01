<?php

namespace App\Admin\Application\UseCases\Role;

use App\Admin\Domain\Entities\Role;
use App\Admin\Services\Role\RoleService;

class GetAllRoleUseCase
{
    protected RoleService $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    /** @return Role[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
