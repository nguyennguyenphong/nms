<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;

/**
 * @extends BaseRepositoryInterface<RetreatEntity>
 */
interface RetreatRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    public function create(RetreatEntity $entity): RetreatEntity;

    public function findById(int $id): RetreatEntity;

    public function update(RetreatEntity $entity): RetreatEntity;

    public function getTotalRetreats(): int;

    public function getTotalDeletedRetreats(): int;

    public function getTotalHiddenRetreats(): int;

    public function getTotalOngoingRetreats(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, ongoing: int}
     */
    public function getStats(): array;
}
