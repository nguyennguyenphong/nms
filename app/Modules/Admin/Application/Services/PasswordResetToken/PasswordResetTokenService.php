<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PasswordResetToken;

use App\Modules\Admin\Application\Contracts\Repositories\PasswordResetTokenRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

class PasswordResetTokenService extends BaseService
{
    public function __construct(
        protected PasswordResetTokenRepositoryInterface $repository,
    ) {}

    /** @return array<int, PasswordResetTokenEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        return $this->transaction(fn (): PasswordResetTokenEntity => $this->repository->create($entity));
    }

    public function findById(int $id): PasswordResetTokenEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PasswordResetTokenEntity $entity): PasswordResetTokenEntity
    {
        return $this->transaction(fn (): PasswordResetTokenEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
