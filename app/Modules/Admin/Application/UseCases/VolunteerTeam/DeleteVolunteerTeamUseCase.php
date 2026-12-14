<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeam;

use App\Modules\Admin\Application\Services\VolunteerTeam\VolunteerTeamService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteVolunteerTeamUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
