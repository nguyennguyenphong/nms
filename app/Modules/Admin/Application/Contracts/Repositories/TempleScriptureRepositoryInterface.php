<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;

/**
 * @extends BaseRepositoryInterface<TempleScriptureEntity>
 */
interface TempleScriptureRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, TempleScriptureEntity>
     */
    public function getAll(): array;

    public function create(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function findById(int $id): TempleScriptureEntity;

    public function update(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function getTotalScriptures(): int;

    public function getTotalHiddenData(): int;

    public function getTotalDownloads(): int;

    public function getTotalViews(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, totalDownloads: int, totalViews: int}
     */
    public function getStats(): array;
}
