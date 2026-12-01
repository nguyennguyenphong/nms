<?php

namespace App\Modules\Admin\Application\UseCases\VolunteerTeamMember;

use App\Modules\Admin\Application\Services\VolunteerTeamMember\VolunteerTeamMemberService;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use Illuminate\Support\Facades\Auth;

class CreateVolunteerTeamMemberUseCase
{
    protected VolunteerTeamMemberService $service;

    public function __construct(VolunteerTeamMemberService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): VolunteerTeamMemberEntity
    {
        $entity = VolunteerTeamMemberEntity::create(
            team_id: isset($data['team_id']) ? $data['team_id'] : null,
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : null,
            joined_at: isset($data['joined_at']) ? $data['joined_at'] : null,
            left_at: isset($data['left_at']) ? $data['left_at'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
