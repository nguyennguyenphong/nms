<?php

namespace App\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Admin\Domain\Entities\TempleHistoryTimeline;
use App\Admin\Services\TempleHistoryTimeline\TempleHistoryTimelineService;

class GetAllTempleHistoryTimelineUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    /** @return TempleHistoryTimeline[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
