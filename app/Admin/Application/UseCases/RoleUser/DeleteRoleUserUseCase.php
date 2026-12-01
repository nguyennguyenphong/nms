<?php

namespace App\Admin\Application\UseCases\RoleUser;

use App\Admin\Services\RoleUser\RoleUserService;

class DeleteRoleUserUseCase
{
    protected RoleUserService $service;

    public function __construct(RoleUserService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
