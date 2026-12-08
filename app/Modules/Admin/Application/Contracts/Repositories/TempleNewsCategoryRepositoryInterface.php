<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleNewsCategoryRepositoryInterface
{
    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getAll(): array;

    /**
     * @return array<int, TempleNewsCategoryEntity>
     */
    public function getActive(): array;

    public function create(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function findById(int $id): TempleNewsCategoryEntity;

    public function update(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleNewsCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalTempleNewsCategory(): int;

    public function getActiveTempleNewsCategory(): int;

    public function getInActiveTempleNewsCategory(): int;

    public function getHiddenTempleNewsCategory(): int;

    public function getTotalDeletedData(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
