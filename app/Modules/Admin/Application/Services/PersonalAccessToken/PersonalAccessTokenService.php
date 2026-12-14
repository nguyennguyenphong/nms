<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PersonalAccessToken;

use App\Modules\Admin\Application\Contracts\Repositories\PersonalAccessTokenRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

class PersonalAccessTokenService extends BaseService
{
    public function __construct(
        protected PersonalAccessTokenRepositoryInterface $repository,
    ) {}

    /** @return array<int, PersonalAccessTokenEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        return $this->transaction(fn (): PersonalAccessTokenEntity => $this->repository->create($entity));
    }

    public function findById(int $id): PersonalAccessTokenEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        return $this->transaction(fn (): PersonalAccessTokenEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
