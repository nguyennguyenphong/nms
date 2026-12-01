<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;

interface TempleNotificationLogRepositoryInterface
{
    /** @return TempleNotificationLogEntity[] */
    public function getAll(): array;

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity;

    public function findById(int $id): TempleNotificationLogEntity;

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity;

    public function delete(int $id): bool;
}
