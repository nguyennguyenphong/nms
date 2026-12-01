<?php

namespace App\Admin\Application\UseCases\TempleNotificationLog;

use App\Admin\Domain\Entities\TempleNotificationLog;
use App\Admin\Services\TempleNotificationLog\TempleNotificationLogService;

class GetAllTempleNotificationLogUseCase
{
    protected TempleNotificationLogService $service;

    public function __construct(TempleNotificationLogService $service)
    {
        $this->service = $service;
    }

    /** @return TempleNotificationLog[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
