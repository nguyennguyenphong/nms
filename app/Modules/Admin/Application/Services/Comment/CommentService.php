<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Comment;

use App\Modules\Admin\Application\Contracts\Repositories\CommentRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;

class CommentService extends BaseService
{
    public function __construct(
        protected CommentRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, CommentEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(CommentEntity $entity): CommentEntity
    {
        return $this->transaction(fn (): CommentEntity => $this->repository->create($entity));
    }

    public function findById(int $id): CommentEntity
    {
        return $this->repository->findById($id);
    }

    public function update(CommentEntity $entity): CommentEntity
    {
        return $this->transaction(fn (): CommentEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
