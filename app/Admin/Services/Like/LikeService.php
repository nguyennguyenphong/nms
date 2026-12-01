<?php

namespace App\Admin\Services\Like;

use App\Admin\Domain\Entities\Like as LikeEntity;
use App\Admin\Repositories\Contracts\LikeRepositoryInterface;
use Illuminate\Support\Facades\DB;

class LikeService
{
    protected LikeRepositoryInterface $repository;

    public function __construct(LikeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return LikeEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(LikeEntity $entity): LikeEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): LikeEntity
    {
        return $this->repository->findById($id);
    }

    public function update(LikeEntity $entity): LikeEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
