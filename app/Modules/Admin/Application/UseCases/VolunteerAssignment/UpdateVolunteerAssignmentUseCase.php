<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use Illuminate\Support\Facades\Auth;

class UpdateVolunteerAssignmentUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): VolunteerAssignmentEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = VolunteerAssignmentEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            team_id: isset($data['team_id']) ? $data['team_id'] : $existing->getTeamId(),
            event_id: isset($data['event_id']) ? $data['event_id'] : $existing->getEventId(),
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : $existing->getBuddhistId(),
            task_description: isset($data['task_description']) ? $data['task_description'] : $existing->getTaskDescription(),
            shift_start: isset($data['shift_start']) ? $data['shift_start'] : $existing->getShiftStart(),
            shift_end: isset($data['shift_end']) ? $data['shift_end'] : $existing->getShiftEnd(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
