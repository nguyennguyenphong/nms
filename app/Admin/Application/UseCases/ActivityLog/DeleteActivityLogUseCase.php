<?php

namespace App\Admin\Application\UseCases\ActivityLog;

use App\Admin\Services\ActivityLog\ActivityLogService;

class DeleteActivityLogUseCase
{
    protected ActivityLogService $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
