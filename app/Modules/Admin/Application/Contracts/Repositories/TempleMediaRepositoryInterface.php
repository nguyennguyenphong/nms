<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleMediaRepositoryInterface
{
    /** @return TempleMediaEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleMediaEntity $entity): TempleMediaEntity;

    public function findByCode(string $code): TempleMediaEntity;

    public function update(TempleMediaEntity $entity): TempleMediaEntity;

    public function delete(string $code): bool;
}
