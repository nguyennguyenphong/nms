<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

/**
 * @extends BaseRepositoryInterface<PersonalAccessTokenEntity>
 */
interface PersonalAccessTokenRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity;

    public function findById(int $id): PersonalAccessTokenEntity;

    public function update(PersonalAccessTokenEntity $entity): PersonalAccessTokenEntity;
}
