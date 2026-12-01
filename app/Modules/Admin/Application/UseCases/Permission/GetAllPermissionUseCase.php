<?php

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permission;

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
