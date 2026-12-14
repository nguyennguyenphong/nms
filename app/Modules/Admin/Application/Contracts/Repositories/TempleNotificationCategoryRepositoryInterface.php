<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\ActiveRecordsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;

/**
 * @extends BaseRepositoryInterface<TempleNotificationCategoryEntity>
 * @extends ActiveRecordsRepositoryInterface<TempleNotificationCategoryEntity>
 */
interface TempleNotificationCategoryRepositoryInterface extends ActiveRecordsRepositoryInterface, BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    /** @return list<TempleNotificationCategoryEntity> */
    public function getAll(bool $onlyActive = false): array;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getActive(): array;

    public function create(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function findById(int $id): TempleNotificationCategoryEntity;

    public function update(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function findByDisplayOrder(int $displayOrder): ?TempleNotificationCategoryEntity;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getAvailableParents(?int $excludeId = null): array;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getChildCategories(int $parentId): array;

    /** @return list<array{id: int, title: string}> */
    public function getAssociatedCampaigns(int $categoryId): array;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
