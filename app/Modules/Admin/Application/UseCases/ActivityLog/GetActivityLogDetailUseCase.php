<?php

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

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
