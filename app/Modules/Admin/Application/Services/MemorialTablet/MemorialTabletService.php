<?php

namespace App\Modules\Admin\Application\Services\MemorialTablet;

use App\Modules\Admin\Application\Contracts\Repositories\MemorialTabletRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use Illuminate\Support\Facades\DB;

class MemorialTabletService
{
    protected MemorialTabletRepositoryInterface $repository;

    public function __construct(MemorialTabletRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return MemorialTabletEntity[] */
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
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): MemorialTabletEntity
    {
        return $this->repository->findById($id);
    }

    public function update(MemorialTabletEntity $entity): MemorialTabletEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
