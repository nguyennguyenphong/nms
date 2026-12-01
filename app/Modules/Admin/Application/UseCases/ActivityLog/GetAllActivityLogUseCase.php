<?php

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Domain\Entities\ActivityLog;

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
