<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;

/**
 * @extends BaseRepositoryInterface<TempleEventEntity>
 */
interface TempleEventRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    public function create(TempleEventEntity $entity): TempleEventEntity;

    public function findById(int $id): TempleEventEntity;

    public function update(TempleEventEntity $entity): TempleEventEntity;

    public function findBySortOrder(int $sortOrder): ?TempleEventEntity;

    public function getTotalEvents(): int;

    public function getTotalActiveEvents(): int;

    public function getTotalDeletedEvents(): int;

    public function getTotalHiddenEvents(): int;
}
