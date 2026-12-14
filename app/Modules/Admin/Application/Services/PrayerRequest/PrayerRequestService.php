<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\PrayerRequest;

use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

class PrayerRequestService extends BaseService
{
    public function __construct(
        protected PrayerRequestRepositoryInterface $repository,
    ) {}

    /** @return array<int, PrayerRequestEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getTotalPrayerRequests(): int
    {
        return $this->repository->getTotalPrayerRequests();
    }

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        return $this->transaction(fn (): PrayerRequestEntity => $this->repository->create($entity));
    }

    public function findById(int $id): PrayerRequestEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        return $this->transaction(fn (): PrayerRequestEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
