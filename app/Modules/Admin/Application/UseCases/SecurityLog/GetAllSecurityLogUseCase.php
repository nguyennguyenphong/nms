<?php

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Domain\Entities\SecurityLog;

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
