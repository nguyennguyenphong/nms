<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PermissionModel;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionModelRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

class PermissionModelService extends BaseService
{
    public function __construct(
        protected PermissionModelRepositoryInterface $repository,
    ) {}

    /** @return array<int, PermissionModelEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PermissionModelEntity $entity): PermissionModelEntity
    {
        return $this->transaction(fn (): PermissionModelEntity => $this->repository->create($entity));
    }

    public function findById(int $id): PermissionModelEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PermissionModelEntity $entity): PermissionModelEntity
    {
        return $this->transaction(fn (): PermissionModelEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
