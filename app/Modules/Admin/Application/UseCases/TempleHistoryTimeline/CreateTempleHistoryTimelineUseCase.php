<?php

namespace App\Modules\Admin\Application\UseCases\TempleHistoryTimeline;

use App\Modules\Admin\Application\Services\TempleHistoryTimeline\TempleHistoryTimelineService;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleHistoryTimelineUseCase
{
    protected TempleHistoryTimelineService $service;

    public function __construct(TempleHistoryTimelineService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleHistoryTimelineEntity
    {
        $entity = TempleHistoryTimelineEntity::create(
            code: (string) Str::uuid7(),
            history_year: isset($data['history_year']) ? $data['history_year'] : null,
            history_timeline_name: isset($data['history_timeline_name']) ? $data['history_timeline_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            display_order: isset($data['display_order']) ? $data['display_order'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
