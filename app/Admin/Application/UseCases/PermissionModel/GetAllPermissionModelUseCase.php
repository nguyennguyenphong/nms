<?php

namespace App\Admin\Application\UseCases\PermissionModel;

use App\Admin\Domain\Entities\PermissionModel;
use App\Admin\Services\PermissionModel\PermissionModelService;

class GetAllPermissionModelUseCase
{
    protected PermissionModelService $service;

    public function __construct(PermissionModelService $service)
    {
        $this->service = $service;
    }

    /** @return PermissionModel[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
