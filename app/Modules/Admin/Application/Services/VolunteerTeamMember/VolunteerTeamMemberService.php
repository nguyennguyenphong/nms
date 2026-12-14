<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerTeamMember;

use App\Modules\Admin\Application\Contracts\Repositories\VolunteerTeamMemberRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\VolunteerTeamMember as VolunteerTeamMemberEntity;

class VolunteerTeamMemberService extends BaseService
{
    public function __construct(
        protected VolunteerTeamMemberRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, VolunteerTeamMemberEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        return $this->transaction(fn (): VolunteerTeamMemberEntity => $this->repository->create($entity));
    }

    public function findById(int $id): VolunteerTeamMemberEntity
    {
        return $this->repository->findById($id);
    }

    public function update(VolunteerTeamMemberEntity $entity): VolunteerTeamMemberEntity
    {
        return $this->transaction(fn (): VolunteerTeamMemberEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
