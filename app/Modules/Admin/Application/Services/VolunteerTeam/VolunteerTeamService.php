<?php

namespace App\Modules\Admin\Application\Services\VolunteerTeam;

use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;
use Illuminate\Support\Facades\DB;

class VolunteerTeamService
{
    protected VolunteerTeamRepositoryInterface $repository;

    public function __construct(VolunteerTeamRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return VolunteerTeamEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getTotalVolunteerTeams(): int
    {
        return $this->repository->getTotalVolunteerTeams();
    }

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): VolunteerTeamEntity
    {
        return $this->repository->findById($id);
    }

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
