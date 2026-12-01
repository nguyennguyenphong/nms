<?php

namespace App\Modules\Admin\Application\Services\EmailSubscriber;

use App\Modules\Admin\Application\Contracts\Repositories\EmailSubscriberRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EmailSubscriberService
{
    protected EmailSubscriberRepositoryInterface $repository;

    public function __construct(EmailSubscriberRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return EmailSubscriberEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): EmailSubscriberEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getCounts(): array
    {
        return $this->repository->getCounts();
    }
}
