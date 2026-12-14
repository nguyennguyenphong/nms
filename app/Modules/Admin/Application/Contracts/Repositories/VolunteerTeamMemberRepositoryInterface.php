<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

/**
 * @extends BaseRepositoryInterface<VolunteerTeamMemberEntity>
 */
interface VolunteerTeamMemberRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, VolunteerTeamMemberEntity>
     */
    public function getAll(): array;

    public function create(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity;

    public function findById(int $id): VolunteerTeamMemberEntity;

    public function update(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity;
}
