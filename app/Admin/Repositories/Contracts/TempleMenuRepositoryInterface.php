<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleMenuRepositoryInterface
{
    /** @return TempleMenuEntity[] */
    public function getAll(): array;

    public function create(TempleMenuEntity $entity): TempleMenuEntity;

    public function findByCode(string $code): TempleMenuEntity;

    public function update(TempleMenuEntity $entity): TempleMenuEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;
}
