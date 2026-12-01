<?php

namespace App\Admin\Application\UseCases\Role;

use App\Admin\Domain\Entities\Role as RoleEntity;
use App\Admin\Services\Role\RoleService;

class GetRoleDetailUseCase
{
    protected RoleService $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): RoleEntity
    {
        return $this->service->findByCode($code);
    }
}
