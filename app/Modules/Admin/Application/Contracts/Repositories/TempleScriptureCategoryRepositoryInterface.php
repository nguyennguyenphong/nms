<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleScriptureCategoryRepositoryInterface
{
    /** @return TempleScriptureCategoryEntity[] */
    public function getAll(): array;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity;

    public function findByCode(string $code): TempleScriptureCategoryEntity;

    public function update(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity;

    public function delete(string $code): bool;

    public function findByDisplayOrder(int $displayOrder): ?TempleScriptureCategoryEntity;

    public function getMaxDisplayOrder(): int;

    public function getTotalCategories(): int;

    public function getActiveTempleScriptureCategory(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
