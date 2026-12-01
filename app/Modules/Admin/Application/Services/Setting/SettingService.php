<?php

namespace App\Modules\Admin\Application\Services\Setting;

use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;
use Illuminate\Support\Facades\DB;

class SettingService
{
    protected SettingRepositoryInterface $repository;

    public function __construct(SettingRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return SettingEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(SettingEntity $entity): SettingEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): SettingEntity
    {
        return $this->repository->findById($id);
    }

    public function update(SettingEntity $entity): SettingEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
