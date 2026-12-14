<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

/**
 * @extends BaseRepositoryInterface<TempleHeroEntity>
 */
interface TempleHeroRepositoryInterface extends BaseRepositoryInterface
{
    public function create(TempleHeroEntity $entity): TempleHeroEntity;

    public function findById(int $id): TempleHeroEntity;

    public function update(TempleHeroEntity $entity): TempleHeroEntity;
}
