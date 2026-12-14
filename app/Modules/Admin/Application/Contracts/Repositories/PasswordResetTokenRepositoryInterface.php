<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

/**
 * @extends BaseRepositoryInterface<PasswordResetTokenEntity>
 */
interface PasswordResetTokenRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PasswordResetTokenEntity $entity): PasswordResetTokenEntity;

    public function findById(int $id): PasswordResetTokenEntity;

    public function update(PasswordResetTokenEntity $entity): PasswordResetTokenEntity;
}
