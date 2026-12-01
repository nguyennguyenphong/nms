<?php

namespace App\Admin\Application\UseCases\ActivityLog;

use App\Admin\Domain\Entities\ActivityLog;
use App\Admin\Services\ActivityLog\ActivityLogService;

class GetAllActivityLogUseCase
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    /** @return ActivityLog[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
