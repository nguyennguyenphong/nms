<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

class GetVolunteerAssignmentDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerAssignmentService $service,
    ) {}

    public function execute(int $id): VolunteerAssignmentEntity
    {
        return $this->service->findById($id);
    }
}
