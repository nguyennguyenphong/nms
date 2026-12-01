<?php

namespace App\Modules\Admin\Application\Services\Retreat;

use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RetreatService
{
    protected RetreatRepositoryInterface $repository;

    public function __construct(RetreatRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return RetreatEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RetreatEntity $entity): RetreatEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): RetreatEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(RetreatEntity $entity): RetreatEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalRetreats(): int
    {
        return $this->repository->getTotalRetreats();
    }

    public function getTotalDeletedRetreats(): int
    {
        return $this->repository->getTotalDeletedRetreats();
    }

    public function getTotalHiddenRetreats(): int
    {
        return $this->repository->getTotalHiddenRetreats();
    }

    public function getTotalOngoingRetreats(): int
    {
        return $this->repository->getTotalOngoingRetreats();
    }
}
