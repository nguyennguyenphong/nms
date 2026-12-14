<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

class UpdateTempleHistoryTimelineUseCase extends BaseUseCase
{
    public function __construct(protected TempleHistoryTimelineService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleHistoryTimelineEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleHistoryTimelineEntity::update(
            id: $existing->getId(),
            historyYear: isset($data['history_year']) ? (int) $data['history_year'] : $existing->getHistoryYear(),
            historyTimelineName: isset($data['history_timeline_name']) ? (string) $data['history_timeline_name'] : $existing->getHistoryTimelineName(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : $existing->getDisplayOrder(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
