<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationLog;

use App\Modules\Admin\Application\Services\TempleNotificationLog\TempleNotificationLogService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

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
