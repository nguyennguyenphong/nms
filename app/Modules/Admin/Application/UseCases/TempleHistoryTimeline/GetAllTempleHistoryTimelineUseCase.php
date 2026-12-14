<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline;

class GetAllTempleHistoryTimelineUseCase extends BaseUseCase
{
    public function __construct(protected TempleHistoryTimelineService $service) {}

    /** @return array<int, TempleHistoryTimeline> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
