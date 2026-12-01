<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

interface TempleTagRepositoryInterface
{
    /** @return TempleTagEntity[] */
    public function getAll(): array;

    public function create(TempleTagEntity $entity): TempleTagEntity;

    public function findByCode(string $code): TempleTagEntity;

    public function update(TempleTagEntity $entity): TempleTagEntity;

    public function delete(string $code): bool;
}
