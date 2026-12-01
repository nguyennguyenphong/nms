<?php

namespace App\Modules\Admin\Application\UseCases\RoleUser;

use App\Modules\Admin\Application\Services\RoleUser\RoleUserService;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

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
