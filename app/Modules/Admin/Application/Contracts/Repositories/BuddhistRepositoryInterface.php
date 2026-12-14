<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;

/**
 * @extends BaseRepositoryInterface<BuddhistEntity>
 */
interface BuddhistRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, BuddhistEntity>
     */
    public function getAll(): array;

    public function create(BuddhistEntity $entity): BuddhistEntity;

    public function findById(int $id): BuddhistEntity;

    public function update(BuddhistEntity $entity): BuddhistEntity;

    public function getTotalBuddhists(): int;

    public function getTotalHiddenData(): int;
}
