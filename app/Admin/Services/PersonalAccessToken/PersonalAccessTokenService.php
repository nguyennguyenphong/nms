<?php

namespace App\Admin\Services\PersonalAccessToken;

use App\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use App\Admin\Repositories\Contracts\PersonalAccessTokenRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokenService
{
    protected PersonalAccessTokenRepositoryInterface $repository;

    public function __construct(PersonalAccessTokenRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return PersonalAccessTokenEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): PersonalAccessTokenEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
