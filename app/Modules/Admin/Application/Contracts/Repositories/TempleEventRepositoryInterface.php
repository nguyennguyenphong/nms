<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleEventRepositoryInterface
{
    /** @return TempleEventEntity[] */
    public function getAll(): array;

    public function create(TempleEventEntity $entity): TempleEventEntity;

    public function findByCode(string $code): TempleEventEntity;

    public function update(TempleEventEntity $entity): TempleEventEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findBySortOrder(int $sortOrder): ?TempleEventEntity;

    public function getTotalEvents(): int;

    public function getTotalDeletedEvents(): int;

    public function getTotalHiddenEvents(): int;
}
