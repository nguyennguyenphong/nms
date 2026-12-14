<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationLog;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationLogRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNotificationLog as TempleNotificationLogEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNotificationLogService extends BaseService
{
    public function __construct(
        protected TempleNotificationLogRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, TempleNotificationLogEntity>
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

    /**
     * @return array{total: int, sent: int, delivered: int, failed: int}
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    public function create(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        return $this->transaction(fn (): TempleNotificationLogEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleNotificationLogEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleNotificationLogEntity $entity): TempleNotificationLogEntity
    {
        return $this->transaction(fn (): TempleNotificationLogEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
