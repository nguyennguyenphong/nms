<?php

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Domain\Entities\RoleUser;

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
