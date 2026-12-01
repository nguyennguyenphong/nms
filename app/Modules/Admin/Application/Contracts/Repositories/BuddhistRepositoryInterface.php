<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BuddhistRepositoryInterface
{
    /** @return BuddhistEntity[] */
    public function getAll(): array;

    public function create(BuddhistEntity $entity): BuddhistEntity;

    public function findById(int $id): BuddhistEntity;

    public function update(BuddhistEntity $entity): BuddhistEntity;

    public function delete(int $id): bool;

    public function getTotalBuddhists(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;

    public function getPaginated(array $filters): LengthAwarePaginator;
}
