<?php

namespace App\Modules\Admin\Application\Services\PermissionModel;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionModelRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;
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

    public function findById(int $id): PermissionModelEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PermissionModelEntity $entity): PermissionModelEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
