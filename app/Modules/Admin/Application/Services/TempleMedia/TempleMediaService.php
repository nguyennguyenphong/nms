<?php

namespace App\Modules\Admin\Application\Services\TempleMedia;

use App\Modules\Admin\Application\Contracts\Repositories\TempleMediaRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TempleMediaService
{
    protected TempleMediaRepositoryInterface $repository;

    public function __construct(TempleMediaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleMediaEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleMediaEntity $entity): TempleMediaEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleMediaEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleMediaEntity $entity): TempleMediaEntity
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
