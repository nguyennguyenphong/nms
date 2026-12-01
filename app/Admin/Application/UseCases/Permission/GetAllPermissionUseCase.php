<?php

namespace App\Admin\Application\UseCases\Permission;

use App\Admin\Domain\Entities\Permission;
use App\Admin\Services\Permission\PermissionService;

class GetAllPermissionUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    /** @return Permission[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
