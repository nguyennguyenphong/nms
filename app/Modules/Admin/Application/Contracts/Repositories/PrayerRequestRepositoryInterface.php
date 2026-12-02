<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

interface PrayerRequestRepositoryInterface
{
    /** @return PrayerRequestEntity[] */
    public function getAll(): array;

    public function getTotalPrayerRequests(): int;

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity;

    public function findById(int $id): PrayerRequestEntity;

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity;

    public function delete(int $id): bool;
}
