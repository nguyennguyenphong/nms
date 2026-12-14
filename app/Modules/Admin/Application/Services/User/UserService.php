<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\User;

use App\Modules\Admin\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}

    /**
     * @return array<int, UserEntity>
     */
    public function getAll(): array
    {
        return $this->users->getAll();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->users->getPaginated($filters);
    }

    public function create(UserEntity $entity): UserEntity
    {
        return $this->transaction(fn (): UserEntity => $this->users->create($entity));
    }

    public function findById(int $id): UserEntity
    {
        return $this->users->findById($id);
    }

    public function update(UserEntity $entity): UserEntity
    {
        return $this->transaction(fn (): UserEntity => $this->users->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->users->delete($id));
    }

    /**
     * @return array<int, mixed>
     */
    public function getUsersForCombobox(): array
    {
        return $this->users->getForCombobox();
    }
}
