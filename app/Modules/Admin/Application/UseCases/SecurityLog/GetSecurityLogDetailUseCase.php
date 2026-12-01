<?php

namespace App\Modules\Admin\Application\UseCases\SecurityLog;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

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
