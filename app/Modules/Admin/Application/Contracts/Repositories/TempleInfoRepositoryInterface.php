<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleInfo;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

/**
 * @extends BaseRepositoryInterface<TempleInfoEntity>
 */
interface TempleInfoRepositoryInterface extends BaseRepositoryInterface
{
    public function create(TempleInfoEntity $entity): TempleInfoEntity;

    public function findById(int $id): TempleInfoEntity;

    public function update(TempleInfoEntity $entity): TempleInfoEntity;

    public function get(): ?TempleInfo;

    public function hasRecord(): bool;

    public function hasContactInformation(): bool;
}
