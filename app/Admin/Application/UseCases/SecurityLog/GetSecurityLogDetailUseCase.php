<?php

namespace App\Admin\Application\UseCases\SecurityLog;

use App\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use App\Admin\Services\SecurityLog\SecurityLogService;

class GetSecurityLogDetailUseCase
{
    protected SecurityLogService $service;

    public function __construct(SecurityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): SecurityLogEntity
    {
        return $this->service->findById($id);
    }
}
