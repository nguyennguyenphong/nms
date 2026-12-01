<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

interface VolunteerAssignmentRepositoryInterface
{
    /** @return VolunteerAssignmentEntity[] */
    public function getAll(): array;

    public function create(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity;

    public function findByCode(string $code): VolunteerAssignmentEntity;

    public function update(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity;

    public function delete(string $code): bool;
}
