<?php

namespace App\Admin\Application\UseCases\Permission;

use App\Admin\Domain\Entities\Permission as PermissionEntity;
use App\Admin\Services\Permission\PermissionService;

class UpdatePermissionUseCase
{
    protected PermissionService $service;

    public function __construct(PermissionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): PermissionEntity
    {
        throw new \Exception('Entity cannot be identified for update');
        $entity = PermissionEntity::update(

        );

        return $this->service->update($entity);
    }
}
