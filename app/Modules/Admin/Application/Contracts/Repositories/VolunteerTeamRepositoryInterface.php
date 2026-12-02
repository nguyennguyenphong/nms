<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

interface VolunteerTeamRepositoryInterface
{
    /** @return VolunteerTeamEntity[] */
    public function getAll(): array;

    public function getTotalVolunteerTeams(): int;

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity;

    public function findById(int $id): VolunteerTeamEntity;

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity;

    public function delete(int $id): bool;
}
