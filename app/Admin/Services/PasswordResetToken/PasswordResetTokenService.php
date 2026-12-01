<?php

namespace App\Admin\Services\PasswordResetToken;

use App\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;
use App\Admin\Repositories\Contracts\PasswordResetTokenRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PasswordResetTokenService
{
    protected PasswordResetTokenRepositoryInterface $repository;

    public function __construct(PasswordResetTokenRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return PasswordResetTokenEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): PasswordResetTokenEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
