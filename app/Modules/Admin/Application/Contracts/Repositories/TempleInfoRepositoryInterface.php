<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleInfo;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

interface TempleInfoRepositoryInterface
{
    /** @return TempleInfoEntity[] */
    public function getAll(): array;

    public function create(TempleInfoEntity $entity): TempleInfoEntity;

    public function findById(int $id): TempleInfoEntity;

    public function update(TempleInfoEntity $entity): TempleInfoEntity;

    public function delete(int $id): bool;

    public function get(): ?TempleInfo;

    public function hasRecord(): bool;

    public function hasContactInformation(): bool;
}
