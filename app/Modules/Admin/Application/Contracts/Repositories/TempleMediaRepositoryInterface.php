<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;

/**
 * @extends BaseRepositoryInterface<TempleMediaEntity>
 */
interface TempleMediaRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    public function create(TempleMediaEntity $entity): TempleMediaEntity;

    public function findById(int $id): TempleMediaEntity;

    public function update(TempleMediaEntity $entity): TempleMediaEntity;
}
