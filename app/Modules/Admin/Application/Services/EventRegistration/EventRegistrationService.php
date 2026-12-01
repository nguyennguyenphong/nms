<?php

namespace App\Modules\Admin\Application\Services\EventRegistration;

use App\Modules\Admin\Application\Contracts\Repositories\EventRegistrationRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use Illuminate\Support\Facades\DB;

class EventRegistrationService
{
    protected EventRegistrationRepositoryInterface $repository;

    public function __construct(EventRegistrationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return EventRegistrationEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): EventRegistrationEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
