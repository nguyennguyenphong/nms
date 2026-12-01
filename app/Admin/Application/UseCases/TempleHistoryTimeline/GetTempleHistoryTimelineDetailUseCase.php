<?php

namespace App\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use App\Admin\Services\TempleHistoryTimeline\TempleHistoryTimelineService;

class GetTempleHistoryTimelineDetailUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleHistoryTimelineEntity
    {
        return $this->service->findByCode($code);
    }
}
