<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Comment as CommentEntity;

interface CommentRepositoryInterface
{
    /** @return CommentEntity[] */
    public function getAll(): array;

    public function create(CommentEntity $entity): CommentEntity;

    public function findByCode(string $code): CommentEntity;

    public function update(CommentEntity $entity): CommentEntity;

    public function delete(string $code): bool;
}
