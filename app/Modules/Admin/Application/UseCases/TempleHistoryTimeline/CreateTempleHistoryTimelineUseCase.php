<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

class CreateTempleHistoryTimelineUseCase extends BaseUseCase
{
    public function __construct(protected TempleHistoryTimelineService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleHistoryTimelineEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleHistoryTimelineEntity::create(
            historyYear: isset($data['history_year']) ? (int) $data['history_year'] : null,
            historyTimelineName: isset($data['history_timeline_name']) ? (string) $data['history_timeline_name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
