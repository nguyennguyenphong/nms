<?php

namespace App\Admin\Services\UserSession;

use App\Admin\Domain\Entities\UserSession as UserSessionEntity;
use App\Admin\Repositories\Contracts\UserSessionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UserSessionService
{
    protected UserSessionRepositoryInterface $repository;

    public function __construct(UserSessionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return UserSessionEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(UserSessionEntity $entity): UserSessionEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): UserSessionEntity
    {
        return $this->repository->findById($id);
    }

    public function update(UserSessionEntity $entity): UserSessionEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
