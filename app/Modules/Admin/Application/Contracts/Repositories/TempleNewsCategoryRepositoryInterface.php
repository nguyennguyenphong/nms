<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleNewsCategoryRepositoryInterface
{
    public function getAll(bool $onlyActive = false): array;

    public function getActive(): array;

    public function create(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function findById(int $id): TempleNewsCategoryEntity;

    public function update(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleNewsCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalTempleNewsCategory(): int;

    public function getActiveTempleNewsCategory(): int;

    public function getInActiveTempleNewsCategory(): int;

    public function getHiddenTempleNewsCategory(): int;

    public function getTotalDeletedData(): int;
}
