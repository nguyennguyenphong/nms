<?php

namespace App\Modules\Admin\Application\Services\PrayerRequest;

use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use Illuminate\Support\Facades\DB;

class PrayerRequestService
{
    protected PrayerRequestRepositoryInterface $repository;

    public function __construct(PrayerRequestRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return PrayerRequestEntity[] */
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
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): PrayerRequestEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
