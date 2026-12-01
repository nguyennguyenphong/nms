<?php

namespace App\Admin\Services\Model;

use App\Admin\Domain\Entities\Model as ModelEntity;
use App\Admin\Repositories\Contracts\ModelRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ModelService
{
    protected ModelRepositoryInterface $repository;

    public function __construct(ModelRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return ModelEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ModelEntity $entity): ModelEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): ModelEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(ModelEntity $entity): ModelEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
