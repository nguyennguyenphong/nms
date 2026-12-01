<?php

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;

class DeletePermissionsUseCase
{
    protected PermissionsService $service;

    public function __construct(PermissionsService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
