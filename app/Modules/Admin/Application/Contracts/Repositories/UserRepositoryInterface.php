<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    /** @return UserEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(UserEntity $entity): UserEntity;

    public function findById(int $id): UserEntity;

    public function update(UserEntity $entity): UserEntity;

    public function delete(int $id): bool;

    public function getForCombobox(): array;
}
