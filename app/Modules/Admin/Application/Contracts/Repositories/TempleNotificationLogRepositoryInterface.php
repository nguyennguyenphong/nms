<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

/**
 * @extends BaseRepositoryInterface<TempleNotificationLogEntity>
 */
interface TempleNotificationLogRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    /**
     * @return array<int, TempleNotificationLogEntity>
     */
    public function getAll(): array;

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity;

    public function findById(int $id): TempleNotificationLogEntity;

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity;

    /**
     * @return array{total: int, sent: int, delivered: int, failed: int}
     */
    public function getStats(): array;
}
