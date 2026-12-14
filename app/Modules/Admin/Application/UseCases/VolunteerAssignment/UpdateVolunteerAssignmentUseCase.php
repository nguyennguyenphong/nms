<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

class UpdateVolunteerAssignmentUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerAssignmentService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): VolunteerAssignmentEntity
    {
        $existing = $this->service->findById($id);
        $entity = VolunteerAssignmentEntity::update(
            id: $existing->getId(),
            teamId: isset($data['team_id']) ? (int) $data['team_id'] : $existing->getTeamId(),
            eventId: isset($data['event_id']) ? (int) $data['event_id'] : $existing->getEventId(),
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : $existing->getBuddhistId(),
            taskDescription: isset($data['task_description']) ? (string) $data['task_description'] : $existing->getTaskDescription(),
            shiftStart: isset($data['shift_start']) ? $data['shift_start'] : $existing->getShiftStart(),
            shiftEnd: isset($data['shift_end']) ? $data['shift_end'] : $existing->getShiftEnd(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
