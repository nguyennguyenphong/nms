<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleAbbotRepositoryInterface
{
    /** @return TempleAbbotEntity[] */
    public function getAll(): array;

    public function create(TempleAbbotEntity $entity): TempleAbbotEntity;

    public function findById(int $id): TempleAbbotEntity;

    public function update(TempleAbbotEntity $entity): TempleAbbotEntity;

    public function delete(int $id): bool;

    public function findByDisplayOrder(int $displayOrder): ?TempleAbbotEntity;

    public function getTotalBiographies(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;

    public function getMaxDisplayOrder(): int;

    public function getPaginated(array $filters): LengthAwarePaginator;
}
