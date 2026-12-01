<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;

/**
 * UseCase to get total count of all charity activities.
 */
class GetTotalCharityActivityUseCase
{
    public function __construct(private readonly CharityActivityService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalActivities();
    }
}
