<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleEventCategoryRepositoryInterface
{
    public function getAll(bool $onlyActive = false): array;

    public function getActive(): array;

    public function create(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function findByCode(string $code): TempleEventCategoryEntity;

    public function update(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleEventCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalTempleEventCategory(): int;

    public function getActiveTempleEventCategory(): int;

    public function getInActiveTempleEventCategory(): int;

    public function getHiddenTempleEventCategory(): int;

    public function getTotalDeletedData(): int;
}
