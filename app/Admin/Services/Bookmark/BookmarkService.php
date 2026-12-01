<?php

namespace App\Admin\Services\Bookmark;

use App\Admin\Domain\Entities\Bookmark as BookmarkEntity;
use App\Admin\Repositories\Contracts\BookmarkRepositoryInterface;
use Illuminate\Support\Facades\DB;

class BookmarkService
{
    protected BookmarkRepositoryInterface $repository;

    public function __construct(BookmarkRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return BookmarkEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(BookmarkEntity $entity): BookmarkEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): BookmarkEntity
    {
        return $this->repository->findById($id);
    }

    public function update(BookmarkEntity $entity): BookmarkEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
