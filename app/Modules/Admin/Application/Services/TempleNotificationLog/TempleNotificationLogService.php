<?php

namespace App\Modules\Admin\Application\Services\TempleNotificationLog;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use Illuminate\Support\Facades\DB;

class TempleNotificationLogService
{
    protected TempleNotificationLogRepositoryInterface $repository;

    public function __construct(TempleNotificationLogRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleNotificationLogEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): TempleNotificationLogEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
