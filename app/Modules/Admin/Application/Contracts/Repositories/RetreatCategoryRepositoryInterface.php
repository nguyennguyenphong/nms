<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface RetreatCategoryRepositoryInterface
{
    /** @return RetreatCategoryEntity[] */
    public function getAll(): array;

    public function create(RetreatCategoryEntity $entity): RetreatCategoryEntity;

    public function findById(int $id): RetreatCategoryEntity;

    public function update(RetreatCategoryEntity $entity): RetreatCategoryEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?RetreatCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalCategories(): int;

    public function getTotalActiveCategories(): int;

    public function getTotalRetreatCategories(): int;

    public function getTotalDeletedCategories(): int;

    public function getTotalHiddenCategories(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
