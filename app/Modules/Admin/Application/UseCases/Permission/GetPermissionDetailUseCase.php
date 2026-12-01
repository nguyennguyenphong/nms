<?php

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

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
