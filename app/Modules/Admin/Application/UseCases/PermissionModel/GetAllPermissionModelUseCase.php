<?php

namespace App\Modules\Admin\Application\UseCases\PermissionModel;

use App\Modules\Admin\Application\Services\PermissionModel\PermissionModelService;
use App\Modules\Admin\Domain\Entities\PermissionModel;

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
