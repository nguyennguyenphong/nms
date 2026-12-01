<?php

namespace App\Admin\Application\UseCases\Permissions;

use App\Admin\Domain\Entities\Permissions;
use App\Admin\Services\Permissions\PermissionsService;

class GetAllPermissionsUseCase
{
    protected PermissionsService $service;

    public function __construct(PermissionsService $service)
    {
        $this->service = $service;
    }

    /** @return Permissions[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
