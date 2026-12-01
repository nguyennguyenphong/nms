<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleInfo;
use App\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

interface TempleInfoRepositoryInterface
{
    /** @return TempleInfoEntity[] */
    public function getAll(): array;

    public function create(TempleInfoEntity $entity): TempleInfoEntity;

    public function findByCode(string $code): TempleInfoEntity;

    public function update(TempleInfoEntity $entity): TempleInfoEntity;

    public function delete(string $code): bool;

    public function get(): ?TempleInfo;

    public function hasRecord(): bool;
}
