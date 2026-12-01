<?php

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;
use App\Modules\Admin\Domain\Entities\Permissions;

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
