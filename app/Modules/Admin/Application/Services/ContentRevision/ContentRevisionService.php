<?php

namespace App\Modules\Admin\Application\Services\ContentRevision;

use App\Modules\Admin\Application\Contracts\Repositories\ContentRevisionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use Illuminate\Support\Facades\DB;

class ContentRevisionService
{
    protected ContentRevisionRepositoryInterface $repository;

    public function __construct(ContentRevisionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return ContentRevisionEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): ContentRevisionEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
