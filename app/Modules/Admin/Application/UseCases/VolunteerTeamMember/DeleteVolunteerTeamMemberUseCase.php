<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteVolunteerTeamMemberUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamMemberService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
