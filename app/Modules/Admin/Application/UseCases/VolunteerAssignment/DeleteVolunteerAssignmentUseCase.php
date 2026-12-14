<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteVolunteerAssignmentUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerAssignmentService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
