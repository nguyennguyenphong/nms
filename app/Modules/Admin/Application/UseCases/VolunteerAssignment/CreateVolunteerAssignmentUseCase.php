<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateVolunteerAssignmentUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): VolunteerAssignmentEntity
    {
        $entity = VolunteerAssignmentEntity::create(
            code: (string) Str::uuid7(),
            team_id: isset($data['team_id']) ? $data['team_id'] : null,
            event_id: isset($data['event_id']) ? $data['event_id'] : null,
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : null,
            task_description: isset($data['task_description']) ? $data['task_description'] : null,
            shift_start: isset($data['shift_start']) ? $data['shift_start'] : null,
            shift_end: isset($data['shift_end']) ? $data['shift_end'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
