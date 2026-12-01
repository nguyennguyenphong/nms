<?php

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Domain\Entities\Role;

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
