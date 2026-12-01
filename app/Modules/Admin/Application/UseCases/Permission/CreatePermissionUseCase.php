<?php

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

class CreatePermissionUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PermissionEntity
    {
        $entity = PermissionEntity::create(

        );

        return $this->service->create($entity);
    }
}
