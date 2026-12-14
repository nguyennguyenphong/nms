<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

interface UserSessionRepositoryInterface
{
    /**
     * @return array<int, UserSessionEntity>
     */
    public function getAll(): array;

    public function create(UserSessionEntity $entity): UserSessionEntity;

    public function findById(string $id): UserSessionEntity;

    public function update(UserSessionEntity $entity): UserSessionEntity;

    public function delete(string $id): bool;
}
