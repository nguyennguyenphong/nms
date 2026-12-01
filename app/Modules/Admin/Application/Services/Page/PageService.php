<?php

namespace App\Modules\Admin\Application\Services\Page;

use App\Modules\Admin\Application\Contracts\Repositories\PageRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use Illuminate\Support\Facades\DB;

class PageService
{
    protected PageRepositoryInterface $repository;

    public function __construct(PageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return PageEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PageEntity $entity): PageEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): PageEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PageEntity $entity): PageEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
