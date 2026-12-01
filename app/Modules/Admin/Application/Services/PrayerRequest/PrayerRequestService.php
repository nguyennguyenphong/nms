<?php

namespace App\Modules\Admin\Application\Services\PrayerRequest;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use App\Modules\Admin\Application\Contracts\Repositories\PrayerRequestRepositoryInterface;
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

    public function create(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): PrayerRequestEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(PrayerRequestEntity $entity): PrayerRequestEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
