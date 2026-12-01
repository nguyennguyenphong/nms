<?php

namespace App\Modules\Admin\Application\Services\TempleMenu;

use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TempleMenuService
{
    protected TempleMenuRepositoryInterface $repository;

    public function __construct(TempleMenuRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleMenuEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleMenuEntity $entity): TempleMenuEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleMenuEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleMenuEntity $entity): TempleMenuEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }
}
