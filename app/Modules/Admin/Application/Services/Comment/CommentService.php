<?php

namespace App\Modules\Admin\Application\Services\Comment;

use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;
use Illuminate\Support\Facades\DB;

class CommentService
{
    protected CommentRepositoryInterface $repository;

    public function __construct(CommentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return CommentEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(CommentEntity $entity): CommentEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): CommentEntity
    {
        return $this->repository->findById($id);
    }

    public function update(CommentEntity $entity): CommentEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
