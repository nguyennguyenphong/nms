<?php

namespace App\Admin\Application\UseCases\VolunteerTeam;

use App\Admin\Domain\Entities\VolunteerTeam;
use App\Admin\Services\VolunteerTeam\VolunteerTeamService;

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
