<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleHistoryTimelineUseCase extends BaseUseCase
{
    public function __construct(protected TempleHistoryTimelineService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
