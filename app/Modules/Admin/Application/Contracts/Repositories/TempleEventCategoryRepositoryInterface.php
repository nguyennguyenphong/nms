<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleEventCategoryRepositoryInterface
{
    public function getAll(): array;

    public function getActive(): array;

    public function create(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function findById(int $id): TempleEventCategoryEntity;

    public function update(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleEventCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalTempleEventCategory(): int;

    public function getActiveTempleEventCategory(): int;

    public function getInActiveTempleEventCategory(): int;

    public function getHiddenTempleEventCategory(): int;

    public function getTotalDeletedData(): int;

    public function getStats(): array;
}
