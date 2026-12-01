<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;

interface CommentRepositoryInterface
{
    /** @return CommentEntity[] */
    public function getAll(): array;

    public function create(CommentEntity $entity): CommentEntity;

    public function findById(int $id): CommentEntity;

    public function update(CommentEntity $entity): CommentEntity;

    public function delete(int $id): bool;
}
