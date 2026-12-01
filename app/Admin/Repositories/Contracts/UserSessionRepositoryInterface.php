<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\UserSession as UserSessionEntity;

interface UserSessionRepositoryInterface
{
    /** @return UserSessionEntity[] */
    public function getAll(): array;

    public function create(UserSessionEntity $entity): UserSessionEntity;

    public function findById(int $id): UserSessionEntity;

    public function update(UserSessionEntity $entity): UserSessionEntity;

    public function delete(int $id): bool;
}
