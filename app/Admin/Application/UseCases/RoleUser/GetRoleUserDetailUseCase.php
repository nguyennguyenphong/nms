<?php

namespace App\Admin\Application\UseCases\RoleUser;

use App\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use App\Admin\Services\RoleUser\RoleUserService;

class GetRoleUserDetailUseCase
{
    protected RoleUserService $service;

    public function __construct(RoleUserService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): RoleUserEntity
    {
        return $this->service->findById($id);
    }
}
