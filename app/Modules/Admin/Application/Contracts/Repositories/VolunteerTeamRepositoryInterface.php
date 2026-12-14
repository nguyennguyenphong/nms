<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

/**
 * @extends BaseRepositoryInterface<VolunteerTeamEntity>
 */
interface VolunteerTeamRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, VolunteerTeamEntity>
     */
    public function getAll(): array;

    public function getTotalVolunteerTeams(): int;

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity;

    public function findById(int $id): VolunteerTeamEntity;

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity;
}
