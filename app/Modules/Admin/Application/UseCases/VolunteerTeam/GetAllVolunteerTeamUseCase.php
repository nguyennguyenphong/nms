<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeam;

class GetAllVolunteerTeamUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamService $service,
    ) {}

    /**
     * @return array<int, VolunteerTeam>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
