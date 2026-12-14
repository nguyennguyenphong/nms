<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember;

class GetAllVolunteerTeamMemberUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamMemberService $service,
    ) {}

    /**
     * @return array<int, VolunteerTeamMember>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
