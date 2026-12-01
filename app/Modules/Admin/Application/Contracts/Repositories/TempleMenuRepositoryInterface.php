<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleMenuRepositoryInterface
{
    /** @return TempleMenuEntity[] */
    public function getAll(): array;

    public function create(TempleMenuEntity $entity): TempleMenuEntity;

    public function findById(int $id): TempleMenuEntity;

    public function update(TempleMenuEntity $entity): TempleMenuEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;
}
