<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Comment as CommentEntity;

/**
 * @extends BaseRepositoryInterface<CommentEntity>
 */
interface CommentRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, CommentEntity>
     */
    public function getAll(): array;

    public function create(CommentEntity $entity): CommentEntity;

    public function findById(int $id): CommentEntity;

    public function update(CommentEntity $entity): CommentEntity;
}
