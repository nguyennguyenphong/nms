<?php

namespace App\Modules\Admin\Application\UseCases\Permissions;

use App\Modules\Admin\Application\Services\Permissions\PermissionsService;
use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;

class GetPermissionsDetailUseCase
{
    protected PermissionsService $service;

    public function __construct(PermissionsService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): PermissionsEntity
    {
        return $this->service->findByCode($code);
    }
}
