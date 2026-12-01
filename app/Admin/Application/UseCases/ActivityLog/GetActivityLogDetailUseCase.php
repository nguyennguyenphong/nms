<?php

namespace App\Admin\Application\UseCases\ActivityLog;

use App\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Admin\Services\ActivityLog\ActivityLogService;

class GetActivityLogDetailUseCase
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): ActivityLogEntity
    {
        return $this->service->findByCode($code);
    }
}
