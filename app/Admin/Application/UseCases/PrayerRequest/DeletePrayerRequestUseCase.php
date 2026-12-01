<?php

namespace App\Admin\Application\UseCases\PrayerRequest;

use App\Admin\Services\PrayerRequest\PrayerRequestService;

class DeletePrayerRequestUseCase
{
    protected PrayerRequestService $service;

    public function __construct(PrayerRequestService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
