<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\ActiveRecordsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

/**
 * @extends ActiveRecordsRepositoryInterface<TempleEventCategoryEntity>
 * @extends BaseRepositoryInterface<TempleEventCategoryEntity>
 */
interface TempleEventCategoryRepositoryInterface extends ActiveRecordsRepositoryInterface, BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    public function create(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function findById(int $id): TempleEventCategoryEntity;

    public function update(TempleEventCategoryEntity $entity): TempleEventCategoryEntity;

    public function findByDisplayOrder(int $displayOrder): ?TempleEventCategoryEntity;

    public function getTotalTempleEventCategory(): int;

    public function getActiveTempleEventCategory(): int;

    public function getInActiveTempleEventCategory(): int;

    public function getHiddenTempleEventCategory(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
