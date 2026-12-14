<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\ActiveRecordsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;

/**
 * @extends ActiveRecordsRepositoryInterface<TempleGalleryCategoryEntity>
 * @extends BaseRepositoryInterface<TempleGalleryCategoryEntity>
 */
interface TempleGalleryCategoryRepositoryInterface extends ActiveRecordsRepositoryInterface, BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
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

    public function getTotalCategories(): int;

    public function getActiveCategories(): int;

    public function getHiddenCategories(): int;

    public function getRootCategoriesCount(): int;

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
