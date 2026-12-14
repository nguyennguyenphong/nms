<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerTeam;

use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\VolunteerTeam as VolunteerTeamEntity;

class VolunteerTeamService extends BaseService
{
    public function __construct(
        protected VolunteerTeamRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, VolunteerTeamEntity>
     */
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
        return $this->transaction(fn (): VolunteerTeamEntity => $this->repository->create($entity));
    }

    public function findById(int $id): VolunteerTeamEntity
    {
        return $this->repository->findById($id);
    }

    public function update(VolunteerTeamEntity $entity): VolunteerTeamEntity
    {
        return $this->transaction(fn (): VolunteerTeamEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
