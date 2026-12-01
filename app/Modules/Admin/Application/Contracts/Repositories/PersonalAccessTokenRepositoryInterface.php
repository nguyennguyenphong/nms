<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

interface PersonalAccessTokenRepositoryInterface
{
    /** @return PersonalAccessTokenEntity[] */
    public function getAll(): array;

    public function create(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity;

    public function findByCode(string $code): PersonalAccessTokenEntity;

    public function update(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity;

    public function delete(string $code): bool;
}
