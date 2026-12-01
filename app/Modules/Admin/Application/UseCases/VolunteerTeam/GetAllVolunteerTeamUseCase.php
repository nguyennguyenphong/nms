<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Domain\Entities\VolunteerTeam;

class GetAllVolunteerTeamUseCase
{
    protected VolunteerTeamService $service;

    public function __construct(VolunteerTeamService $service)
    {
        $this->service = $service;
    }

    /** @return VolunteerTeam[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
