<?php

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Domain\Entities\PrayerRequest;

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
