<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

class GetVolunteerTeamMemberDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected VolunteerTeamMemberService $service,
    ) {}

    public function execute(int $id): VolunteerTeamMemberEntity
    {
        return $this->service->findById($id);
    }
}
