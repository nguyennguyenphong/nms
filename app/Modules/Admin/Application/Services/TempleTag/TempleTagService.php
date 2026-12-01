<?php

namespace App\Modules\Admin\Application\Services\TempleTag;

use App\Modules\Admin\Application\Contracts\Repositories\TempleTagRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use Illuminate\Support\Facades\DB;

class TempleTagService
{
    protected TempleTagRepositoryInterface $repository;

    public function __construct(TempleTagRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleTagEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleTagEntity $entity): TempleTagEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleTagEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleTagEntity $entity): TempleTagEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
