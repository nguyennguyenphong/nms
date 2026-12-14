<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;

/**
 * @extends BaseRepositoryInterface<TempleNewsEntity>
 */
interface TempleNewsRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    /**
     * @return list<TempleNewsEntity>
     */
    public function getAll(): array;

    public function create(TempleNewsEntity $entity): TempleNewsEntity;

    public function findById(int $id): TempleNewsEntity;

    public function update(TempleNewsEntity $entity): TempleNewsEntity;

    public function getTotalNews(): int;

    public function getTotalDeletedNews(): int;

    public function getTotalHiddenNews(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
