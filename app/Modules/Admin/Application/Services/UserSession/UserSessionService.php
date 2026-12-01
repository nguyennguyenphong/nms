<?php

namespace App\Modules\Admin\Application\Services\UserSession;

use App\Modules\Admin\Application\Contracts\Repositories\UserSessionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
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

    public function findById(string $id): UserSessionEntity
    {
        return $this->repository->findById($id);
    }

    public function update(UserSessionEntity $entity): UserSessionEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
