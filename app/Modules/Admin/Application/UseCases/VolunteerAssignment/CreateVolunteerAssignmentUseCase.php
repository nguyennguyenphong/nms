<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

class CreateVolunteerAssignmentUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerAssignmentService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): VolunteerAssignmentEntity
    {
        $authId = $this->resolveAuthId();

        $entity = VolunteerAssignmentEntity::create(
            teamId: isset($data['team_id']) ? (int) $data['team_id'] : null,
            eventId: isset($data['event_id']) ? (int) $data['event_id'] : null,
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            taskDescription: isset($data['task_description']) ? (string) $data['task_description'] : null,
            shiftStart: isset($data['shift_start']) ? $data['shift_start'] : null,
            shiftEnd: isset($data['shift_end']) ? $data['shift_end'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
