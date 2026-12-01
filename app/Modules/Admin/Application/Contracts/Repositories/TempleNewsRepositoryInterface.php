<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleNewsRepositoryInterface
{
    /** @return TempleNewsEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleNewsEntity $entity): TempleNewsEntity;

    public function findByCode(string $code): TempleNewsEntity;

    public function update(TempleNewsEntity $entity): TempleNewsEntity;

    public function delete(string $code): bool;

    public function getTotalNews(): int;

    public function getTotalDeletedNews(): int;

    public function getTotalHiddenNews(): int;
}
