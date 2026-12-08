<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleScriptureCategoryRepositoryInterface
{
    /**
     * @return array<int, TempleScriptureCategoryEntity>
     */
    public function getAll(): array;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity;

    public function findById(int $id): TempleScriptureCategoryEntity;

    public function update(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity;

    public function delete(int $id): bool;

    public function getMaxDisplayOrder(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    public function getTotalCategories(): int;
}
