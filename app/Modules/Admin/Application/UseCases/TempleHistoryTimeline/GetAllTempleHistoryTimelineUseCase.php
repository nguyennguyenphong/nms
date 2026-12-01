<?php

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline;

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
