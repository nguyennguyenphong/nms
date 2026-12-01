<?php

namespace App\Admin\Application\UseCases\Permission;

use App\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Admin\Services\Permission\PermissionService;

class GetPermissionDetailUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): PermissionEntity
    {
        return $this->service->findById($id);
    }
}
