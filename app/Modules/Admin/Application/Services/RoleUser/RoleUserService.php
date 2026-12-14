<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RoleUser;

use App\Modules\Admin\Application\Contracts\Repositories\RoleUserRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

class RoleUserService extends BaseService
{
    public function __construct(
        protected RoleUserRepositoryInterface $repository
    ) {}

    /** @return array<int, RoleUserEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RoleUserEntity $entity): RoleUserEntity
    {
        return $this->transaction(fn (): RoleUserEntity => $this->repository->create($entity));
    }

    public function findById(int $id): RoleUserEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RoleUserEntity $entity): RoleUserEntity
    {
        return $this->transaction(fn (): RoleUserEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
