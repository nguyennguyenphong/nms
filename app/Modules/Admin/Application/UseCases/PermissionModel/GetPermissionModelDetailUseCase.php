<?php

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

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
