<?php

namespace App\Admin\Application\UseCases\Permissions;

use App\Admin\Domain\Entities\Permissions as PermissionsEntity;
use App\Admin\Services\Permissions\PermissionsService;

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
