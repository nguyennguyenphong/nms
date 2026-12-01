<?php

namespace App\Admin\Application\UseCases\Permission;

use App\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Admin\Services\Permission\PermissionService;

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
