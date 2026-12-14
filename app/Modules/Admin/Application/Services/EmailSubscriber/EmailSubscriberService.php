<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\EmailSubscriber;

use App\Modules\Admin\Application\Contracts\Repositories\EmailSubscriberRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class EmailSubscriberService extends BaseService
{
    public function __construct(
        protected EmailSubscriberRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, EmailSubscriberEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        return $this->transaction(fn (): EmailSubscriberEntity => $this->repository->create($entity));
    }

    public function findById(int $id): EmailSubscriberEntity
    {
        return $this->repository->findById($id);
    }

    public function update(EmailSubscriberEntity $entity): EmailSubscriberEntity
    {
        return $this->transaction(fn (): EmailSubscriberEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @return array<string, mixed>
     */
    public function getCounts(): array
    {
        return $this->repository->getCounts();
    }
}
