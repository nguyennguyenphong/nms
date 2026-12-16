<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\User as UserEntity;

/**
 * @extends BaseRepositoryInterface<UserEntity>
 */
interface UserRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    /**
     * @return array<int, UserEntity>
     */
    public function getAll(): array;

    public function create(UserEntity $entity): UserEntity;

    public function findById(int $id): UserEntity;

    public function update(UserEntity $entity): UserEntity;

    public function getForCombobox(): array;

    /**
     * @return array{total: int, active: int, inactive: int, locked: int, deleted: int}
     */
    public function getCounts(): array;
}
