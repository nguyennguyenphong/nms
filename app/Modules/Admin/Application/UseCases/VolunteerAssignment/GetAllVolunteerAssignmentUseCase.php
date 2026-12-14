<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerAssignment;

use App\Modules\Admin\Application\Services\VolunteerAssignment\VolunteerAssignmentService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment;

class GetAllVolunteerAssignmentUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerAssignmentService $service,
    ) {}

    /**
     * @return array<int, VolunteerAssignment>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
