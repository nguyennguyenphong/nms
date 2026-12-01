<?php

namespace App\Modules\Admin\Application\Services\ModelHasMedia;

use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;
use App\Modules\Admin\Application\Contracts\Repositories\ModelHasMediaRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ModelHasMediaService
{
    protected ModelHasMediaRepositoryInterface $repository;

    public function __construct(ModelHasMediaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return ModelHasMediaEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): ModelHasMediaEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
