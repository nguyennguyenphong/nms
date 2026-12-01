<?php

namespace App\Admin\Services\Comment;

use App\Admin\Domain\Entities\Comment as CommentEntity;
use App\Admin\Repositories\Contracts\CommentRepositoryInterface;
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

    public function findByCode(string $code): CommentEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(CommentEntity $entity): CommentEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
