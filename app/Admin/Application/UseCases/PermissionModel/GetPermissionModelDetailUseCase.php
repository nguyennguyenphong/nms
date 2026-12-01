<?php

namespace App\Admin\Application\UseCases\PermissionModel;

use App\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use App\Admin\Services\PermissionModel\PermissionModelService;

class GetPermissionModelDetailUseCase
{
    protected PermissionModelService $service;

    public function __construct(PermissionModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): PermissionModelEntity
    {
        return $this->service->findByCode($code);
    }
}
