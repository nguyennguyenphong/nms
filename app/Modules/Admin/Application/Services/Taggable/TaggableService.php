<?php

namespace App\Modules\Admin\Application\Services\Taggable;

use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Modules\Admin\Application\Contracts\Repositories\TaggableRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TaggableService
{
    protected TaggableRepositoryInterface $repository;

    public function __construct(TaggableRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TaggableEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TaggableEntity $entity): TaggableEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): TaggableEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TaggableEntity $entity): TaggableEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
