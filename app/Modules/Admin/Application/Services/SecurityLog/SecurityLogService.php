<?php

namespace App\Modules\Admin\Application\Services\SecurityLog;

use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use Illuminate\Support\Facades\DB;

class SecurityLogService
{
    protected SecurityLogRepositoryInterface $repository;

    public function __construct(SecurityLogRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return SecurityLogEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(SecurityLogEntity $entity): SecurityLogEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findById(int $id): SecurityLogEntity
    {
        return $this->repository->findById($id);
    }

    public function update(SecurityLogEntity $entity): SecurityLogEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
