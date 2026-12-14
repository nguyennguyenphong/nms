<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;

/**
 * @extends BaseRepositoryInterface<DharmaVoiceEntity>
 */
interface DharmaVoiceRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, DharmaVoiceEntity>
     */
    public function getAll(): array;

    public function create(DharmaVoiceEntity $entity): DharmaVoiceEntity;

    public function findById(int $id): DharmaVoiceEntity;

    public function update(DharmaVoiceEntity $entity): DharmaVoiceEntity;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    public function getTotalVoices(): int;

    public function getTotalHiddenData(): int;
}
