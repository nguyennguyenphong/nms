<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\MemorialTablet;

use App\Modules\Admin\Application\Contracts\Repositories\MemorialTabletRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

class MemorialTabletService extends BaseService
{
    public function __construct(
        protected MemorialTabletRepositoryInterface $repository,
    ) {}

    /** @return array<int, MemorialTabletEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getTotalMemorialTablets(): int
    {
        return $this->repository->getTotalMemorialTablets();
    }

    public function create(MemorialTabletEntity $entity): MemorialTabletEntity
    {
        return $this->transaction(fn (): MemorialTabletEntity => $this->repository->create($entity));
    }

    public function findById(int $id): MemorialTabletEntity
    {
        return $this->repository->findById($id);
    }

    public function update(MemorialTabletEntity $entity): MemorialTabletEntity
    {
        return $this->transaction(fn (): MemorialTabletEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
