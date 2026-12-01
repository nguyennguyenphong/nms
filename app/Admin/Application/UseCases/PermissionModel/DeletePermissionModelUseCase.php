<?php

namespace App\Admin\Application\UseCases\PermissionModel;

use App\Admin\Services\PermissionModel\PermissionModelService;

class DeletePermissionModelUseCase
{
    protected PermissionModelService $service;

    public function __construct(PermissionModelService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
