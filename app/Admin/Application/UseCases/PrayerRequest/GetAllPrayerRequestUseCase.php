<?php

namespace App\Admin\Application\UseCases\PrayerRequest;

use App\Admin\Domain\Entities\PrayerRequest;
use App\Admin\Services\PrayerRequest\PrayerRequestService;

class GetAllPrayerRequestUseCase
{
    protected PrayerRequestService $service;

    public function __construct(PrayerRequestService $service)
    {
        $this->service = $service;
    }

    /** @return PrayerRequest[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
