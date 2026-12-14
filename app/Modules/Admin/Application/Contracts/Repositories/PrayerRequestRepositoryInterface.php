<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

/**
 * @extends BaseRepositoryInterface<PrayerRequestEntity>
 */
interface PrayerRequestRepositoryInterface extends BaseRepositoryInterface
{
    public function getTotalPrayerRequests(): int;

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity;

    public function findById(int $id): PrayerRequestEntity;

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity;
}
