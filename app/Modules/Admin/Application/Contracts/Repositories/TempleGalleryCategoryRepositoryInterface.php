<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleGalleryCategoryRepositoryInterface
{
    public function getAll(bool $onlyActive = false): array;

    public function getActive(): array;

    public function create(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity;

    public function findByCode(string $code): TempleGalleryCategoryEntity;

    public function update(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getMaxDisplayOrder(): int;

    public function getTotalCategories(): int;

    public function getActiveCategories(): int;

    public function getHiddenCategories(): int;

    public function getRootCategoriesCount(): int;

    public function getTotalDeletedData(): int;

    public function getChildCategories(int $parentId): array;

    public function getAssociatedGalleries(int $categoryId): array;

    public function getAvailableParents(?int $excludeId = null): array;
}
