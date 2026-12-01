<?php

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleHistoryTimelineUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleHistoryTimelineEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleHistoryTimelineEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            history_year: isset($data['history_year']) ? $data['history_year'] : $existing->getHistoryYear(),
            history_timeline_name: isset($data['history_timeline_name']) ? $data['history_timeline_name'] : $existing->getHistoryTimelineName(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            is_active: isset($data['is_active']) ? $data['is_active'] : $existing->getIsActive(),
            display_order: isset($data['display_order']) ? $data['display_order'] : $existing->getDisplayOrder(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
