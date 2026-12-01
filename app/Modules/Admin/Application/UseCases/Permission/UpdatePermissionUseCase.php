<?php

namespace App\Modules\Admin\Application\UseCases\Permission;

use App\Modules\Admin\Application\Services\Permission\PermissionService;
use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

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
