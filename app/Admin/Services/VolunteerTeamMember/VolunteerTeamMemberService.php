<?php

namespace App\Admin\Services\VolunteerTeamMember;

use App\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;
use App\Admin\Repositories\Contracts\VolunteerTeamMemberRepositoryInterface;
use Illuminate\Support\Facades\DB;

class VolunteerTeamMemberService
{
    protected VolunteerTeamMemberRepositoryInterface $repository;

    public function __construct(VolunteerTeamMemberRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return VolunteerTeamMemberEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): VolunteerTeamMemberEntity
    {
        return $this->repository->findById($id);
    }

    public function update(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
