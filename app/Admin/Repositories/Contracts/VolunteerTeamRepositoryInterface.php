<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

interface VolunteerTeamRepositoryInterface
{
    /** @return VolunteerTeamEntity[] */
    public function getAll(): array;

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity;

    public function findByCode(string $code): VolunteerTeamEntity;

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity;

    public function delete(string $code): bool;
}
