<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

class GetVolunteerAssignmentDetailUseCase
{
    protected VolunteerAssignmentService $service;

    public function __construct(VolunteerAssignmentService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): VolunteerAssignmentEntity
    {
        return $this->service->findByCode($code);
    }
}
