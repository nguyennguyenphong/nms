<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

class GetVolunteerTeamDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamService $service,
    ) {}

    public function execute(int $id): VolunteerTeamEntity
    {
        return $this->service->findById($id);
    }
}
