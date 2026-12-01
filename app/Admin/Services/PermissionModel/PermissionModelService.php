<?php

namespace App\Admin\Services\PermissionModel;

use App\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
use App\Admin\Repositories\Contracts\PermissionModelRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PermissionModelService
{
    protected PermissionModelRepositoryInterface $repository;

    public function __construct(PermissionModelRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return PermissionModelEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PermissionModelEntity $entity): PermissionModelEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): PermissionModelEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(PermissionModelEntity $entity): PermissionModelEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
