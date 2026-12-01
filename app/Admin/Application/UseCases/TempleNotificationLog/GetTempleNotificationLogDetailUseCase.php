<?php

namespace App\Admin\Application\UseCases\TempleNotificationLog;

use App\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use App\Admin\Services\TempleNotificationLog\TempleNotificationLogService;

class GetTempleNotificationLogDetailUseCase
{
    protected TempleNotificationLogService $service;

    public function __construct(TempleNotificationLogService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleNotificationLogEntity
    {
        return $this->service->findByCode($code);
    }
}
