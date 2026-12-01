<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

interface PasswordResetTokenRepositoryInterface
{
    /** @return PasswordResetTokenEntity[] */
    public function getAll(): array;

    public function create(PasswordResetTokenEntity $entity): PasswordResetTokenEntity;

    public function findById(int $id): PasswordResetTokenEntity;

    public function update(PasswordResetTokenEntity $entity): PasswordResetTokenEntity;

    public function delete(int $id): bool;
}
