<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerAssignment;

use App\Modules\Admin\Application\Contracts\Repositories\VolunteerAssignmentRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;

class VolunteerAssignmentService extends BaseService
{
    public function __construct(
        protected VolunteerAssignmentRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, VolunteerAssignmentEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        return $this->transaction(fn (): VolunteerAssignmentEntity => $this->repository->create($entity));
    }

    public function findById(int $id): VolunteerAssignmentEntity
    {
        return $this->repository->findById($id);
    }

    public function update(VolunteerAssignmentEntity $entity): VolunteerAssignmentEntity
    {
        return $this->transaction(fn (): VolunteerAssignmentEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
