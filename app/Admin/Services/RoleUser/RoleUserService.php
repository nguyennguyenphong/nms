<?php

namespace App\Admin\Services\RoleUser;

use App\Admin\Domain\Entities\RoleUser as RoleUserEntity;
use App\Admin\Repositories\Contracts\RoleUserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class RoleUserService
{
    protected RoleUserRepositoryInterface $repository;

    public function __construct(RoleUserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return RoleUserEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RoleUserEntity $entity): RoleUserEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): RoleUserEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RoleUserEntity $entity): RoleUserEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
