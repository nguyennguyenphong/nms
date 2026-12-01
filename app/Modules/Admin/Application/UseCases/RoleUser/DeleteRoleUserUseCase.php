<?php

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;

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
