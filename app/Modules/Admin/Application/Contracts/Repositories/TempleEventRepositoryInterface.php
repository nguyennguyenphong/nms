<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleEventRepositoryInterface
{
    /** @return TempleEventEntity[] */
    public function getAll(): array;

    public function create(TempleEventEntity $entity): TempleEventEntity;

    public function findById(int $id): TempleEventEntity;

    public function update(TempleEventEntity $entity): TempleEventEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findBySortOrder(int $sortOrder): ?TempleEventEntity;

    public function getTotalEvents(): int;

    public function getTotalActiveEvents(): int;

    public function getTotalDeletedEvents(): int;

    public function getTotalHiddenEvents(): int;

    public function getStats(): array;
}
