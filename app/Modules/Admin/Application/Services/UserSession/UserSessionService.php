<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\UserSession;

use App\Modules\Admin\Application\Contracts\Repositories\UserSessionRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class UserSessionService extends BaseService
{
    public function __construct(
        protected UserSessionRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, UserSessionEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(UserSessionEntity $entity): UserSessionEntity
    {
        return $this->transaction(fn (): UserSessionEntity => $this->repository->create($entity));
    }

    public function findById(string $id): UserSessionEntity
    {
        return $this->repository->findById($id);
    }

    public function update(UserSessionEntity $entity): UserSessionEntity
    {
        return $this->transaction(fn (): UserSessionEntity => $this->repository->update($entity));
    }

    public function delete(string $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
