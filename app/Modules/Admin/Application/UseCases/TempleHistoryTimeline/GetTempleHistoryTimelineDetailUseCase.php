<?php

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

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
