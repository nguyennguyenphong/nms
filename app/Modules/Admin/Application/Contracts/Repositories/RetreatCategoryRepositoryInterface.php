<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;

/**
 * @extends BaseRepositoryInterface<RetreatCategoryEntity>
 */
interface RetreatCategoryRepositoryInterface extends BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    public function create(RetreatCategoryEntity $entity): RetreatCategoryEntity;

    public function findById(int $id): RetreatCategoryEntity;

    public function update(RetreatCategoryEntity $entity): RetreatCategoryEntity;

    public function findByDisplayOrder(int $displayOrder): ?RetreatCategoryEntity;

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
