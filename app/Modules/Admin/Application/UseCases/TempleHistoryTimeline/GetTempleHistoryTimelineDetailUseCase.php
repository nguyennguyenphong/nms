<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

class GetTempleHistoryTimelineDetailUseCase extends BaseUseCase
{
    public function __construct(protected TempleHistoryTimelineService $service) {}

    public function execute(int $id): TempleHistoryTimelineEntity
    {
        return $this->service->findById($id);
    }
}
