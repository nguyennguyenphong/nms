<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

interface PrayerRequestRepositoryInterface
{
    /** @return PrayerRequestEntity[] */
    public function getAll(): array;

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity;

    public function findByCode(string $code): PrayerRequestEntity;

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity;

    public function delete(string $code): bool;
}
