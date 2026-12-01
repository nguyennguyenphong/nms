<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog;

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
