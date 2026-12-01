<?php

namespace App\Admin\Application\UseCases\PrayerRequest;

use App\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use App\Admin\Services\PrayerRequest\PrayerRequestService;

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
