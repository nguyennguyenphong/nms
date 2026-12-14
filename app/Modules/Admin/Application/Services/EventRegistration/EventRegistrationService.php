<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\EventRegistration;

use App\Modules\Admin\Application\Contracts\Repositories\EventRegistrationRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;

class EventRegistrationService extends BaseService
{
    public function __construct(
        protected EventRegistrationRepositoryInterface $repository,
    ) {}

    /** @return array<int, EventRegistrationEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        return $this->transaction(fn (): EventRegistrationEntity => $this->repository->create($entity));
    }

    public function findById(int $id): EventRegistrationEntity
    {
        return $this->repository->findById($id);
    }

    public function update(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        return $this->transaction(fn (): EventRegistrationEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
