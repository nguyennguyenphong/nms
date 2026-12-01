<?php

namespace App\Modules\Admin\Application\UseCases\Role;

use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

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
