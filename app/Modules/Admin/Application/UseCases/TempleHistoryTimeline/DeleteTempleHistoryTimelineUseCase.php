<?php

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;

class DeleteTempleHistoryTimelineUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
