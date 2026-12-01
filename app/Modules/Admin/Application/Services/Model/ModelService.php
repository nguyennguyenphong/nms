<?php

namespace App\Modules\Admin\Application\Services\Model;

use App\Modules\Admin\Application\Contracts\Repositories\ModelRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;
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

    public function findById(int $id): ModelEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ModelEntity $entity): ModelEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
