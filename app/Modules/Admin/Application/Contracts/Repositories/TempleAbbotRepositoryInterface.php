<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;

/**
 * @extends BaseRepositoryInterface<TempleAbbotEntity>
 */
interface TempleAbbotRepositoryInterface extends BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    public function create(TempleAbbotEntity $entity): TempleAbbotEntity;

    public function findById(int $id): TempleAbbotEntity;

    public function update(TempleAbbotEntity $entity): TempleAbbotEntity;

    public function findByDisplayOrder(int $displayOrder): ?TempleAbbotEntity;

    public function getTotalBiographies(): int;

    public function getTotalRecords(): int;

    public function getTotalHiddenData(): int;

    /**
     * @return array{total: int, current: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
