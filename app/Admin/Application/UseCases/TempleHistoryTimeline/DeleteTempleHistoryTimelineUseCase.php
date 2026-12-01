<?php

namespace App\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Admin\Services\TempleHistoryTimeline\TempleHistoryTimelineService;

class DeleteTempleHistoryTimelineUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
