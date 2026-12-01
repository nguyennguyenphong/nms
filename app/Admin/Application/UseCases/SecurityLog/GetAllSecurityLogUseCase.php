<?php

namespace App\Admin\Application\UseCases\SecurityLog;

use App\Admin\Domain\Entities\SecurityLog;
use App\Admin\Services\SecurityLog\SecurityLogService;

class GetAllSecurityLogUseCase
{
    protected SecurityLogService $service;

    public function __construct(SecurityLogService $service)
    {
        $this->service = $service;
    }

    /** @return SecurityLog[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
