<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;

class DeleteTempleNotificationLogUseCase
{
    protected TempleNotificationLogService $service;

    public function __construct(TempleNotificationLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
