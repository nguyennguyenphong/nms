<?php

namespace App\Modules\Admin\Application\Services\VolunteerAssignment;

use App\Modules\Admin\Application\Contracts\Repositories\VolunteerAssignmentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use Illuminate\Support\Facades\DB;

class VolunteerAssignmentService
{
    protected VolunteerAssignmentRepositoryInterface $repository;

    public function __construct(VolunteerAssignmentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return VolunteerAssignmentEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): VolunteerAssignmentEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
