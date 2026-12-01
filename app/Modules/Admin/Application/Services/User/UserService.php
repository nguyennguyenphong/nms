<?php

namespace App\Modules\Admin\Application\Services\User;

use App\Modules\Admin\Domain\Entities\User as UserEntity;
use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}

    public function getAll(): array
    {
        return $this->users->getAll();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->users->getPaginated($filters);
    }

    public function create(UserEntity $entity): UserEntity
    {
        return DB::transaction(fn () => $this->users->create($entity));
    }

    public function findByCode(string $code): UserEntity
    {
        return $this->users->findByCode($code);
    }

    public function update(UserEntity $entity): UserEntity
    {
        return DB::transaction(fn () => $this->users->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->users->delete($code));
    }

    public function getUsersForCombobox(): array
    {
        return $this->users->getForCombobox();
    }
}
