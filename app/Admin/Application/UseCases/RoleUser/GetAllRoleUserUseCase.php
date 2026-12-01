<?php

namespace App\Admin\Application\UseCases\RoleUser;

use App\Admin\Domain\Entities\RoleUser;
use App\Admin\Services\RoleUser\RoleUserService;

class GetAllRoleUserUseCase
{
    protected RoleUserService $service;

    public function __construct(RoleUserService $service)
    {
        $this->service = $service;
    }

    /** @return RoleUser[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
