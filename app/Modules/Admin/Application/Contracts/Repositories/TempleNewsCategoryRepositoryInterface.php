<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\ActiveRecordsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;

/**
 * @extends ActiveRecordsRepositoryInterface<TempleNewsCategoryEntity>
 * @extends BaseRepositoryInterface<TempleNewsCategoryEntity>
 */
interface TempleNewsCategoryRepositoryInterface extends ActiveRecordsRepositoryInterface, BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    public function create(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function findById(int $id): TempleNewsCategoryEntity;

    public function update(TempleNewsCategoryEntity $entity): TempleNewsCategoryEntity;

    public function findByDisplayOrder(int $displayOrder): ?TempleNewsCategoryEntity;

    public function getTotalTempleNewsCategory(): int;

    public function getActiveTempleNewsCategory(): int;

    public function getInActiveTempleNewsCategory(): int;

    public function getHiddenTempleNewsCategory(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
