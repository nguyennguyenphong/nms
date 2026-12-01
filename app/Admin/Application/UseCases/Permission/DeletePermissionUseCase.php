<?php

namespace App\Admin\Application\UseCases\Permission;

use App\Admin\Services\Permission\PermissionService;

class DeletePermissionUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
