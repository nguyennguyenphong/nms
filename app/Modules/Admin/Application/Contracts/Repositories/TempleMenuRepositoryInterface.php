<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;

/**
 * @extends BaseRepositoryInterface<TempleMenuEntity>
 */
interface TempleMenuRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    public function create(TempleMenuEntity $entity): TempleMenuEntity;

    public function findById(int $id): TempleMenuEntity;

    public function update(TempleMenuEntity $entity): TempleMenuEntity;
}
