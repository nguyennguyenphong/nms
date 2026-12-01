<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

interface TempleHeroRepositoryInterface
{
    /** @return TempleHeroEntity[] */
    public function getAll(): array;

    public function create(TempleHeroEntity $entity): TempleHeroEntity;

    public function findByCode(string $code): TempleHeroEntity;

    public function update(TempleHeroEntity $entity): TempleHeroEntity;

    public function delete(string $code): bool;
}
