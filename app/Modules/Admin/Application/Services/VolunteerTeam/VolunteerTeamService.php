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

    public function create(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): VolunteerTeamEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
