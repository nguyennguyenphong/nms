<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;

/**
 * @extends BaseRepositoryInterface<MonasticEntity>
 */
interface MonasticRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    public function create(MonasticEntity $entity): MonasticEntity;

    public function findById(int $id): MonasticEntity;

    public function update(MonasticEntity $entity): MonasticEntity;

    public function getTotalMonastics(): int;

    public function getTotalRecords(): int;

    public function getTotalHiddenData(): int;

    /**
     * @return array{total: int, current: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
