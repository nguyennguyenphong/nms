<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleGalleryCategoryRepositoryInterface
{
    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array;

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getActive(): array;

    public function create(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity;

    public function findById(int $id): TempleGalleryCategoryEntity;

    public function update(TempleGalleryCategoryEntity $entity): TempleGalleryCategoryEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getMaxDisplayOrder(): int;

    public function getTotalCategories(): int;

    public function getActiveCategories(): int;

    public function getHiddenCategories(): int;

    public function getRootCategoriesCount(): int;

    public function getTotalDeletedData(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getChildCategories(int $parentId): array;

    /**
     * @return list<array{id: int, title: string}>
     */
    public function getAssociatedGalleries(int $categoryId): array;

    /**
     * @return list<TempleGalleryCategoryEntity>
     */
    public function getAvailableParents(?int $excludeId = null): array;
}
