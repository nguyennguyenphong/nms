<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

interface VolunteerTeamMemberRepositoryInterface
{
    /** @return VolunteerTeamMemberEntity[] */
    public function getAll(): array;

    public function create(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity;

    public function findById(int $id): VolunteerTeamMemberEntity;

    public function update(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity;

    public function delete(int $id): bool;
}
