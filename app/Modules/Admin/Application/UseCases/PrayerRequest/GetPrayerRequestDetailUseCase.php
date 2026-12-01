<?php

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

class GetPrayerRequestDetailUseCase
{
    protected PrayerRequestService $service;

    public function __construct(PrayerRequestService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): PrayerRequestEntity
    {
        return $this->service->findByCode($code);
    }
}
