<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

/**
 * @extends BaseRepositoryInterface<VolunteerAssignmentEntity>
 */
interface VolunteerAssignmentRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, VolunteerAssignmentEntity>
     */
    public function getAll(): array;

    public function create(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity;

    public function findById(int $id): VolunteerAssignmentEntity;

    public function update(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity;
}
