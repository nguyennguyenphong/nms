<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Setting;

use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

class SettingService extends BaseService
{
    public function __construct(
        protected SettingRepositoryInterface $repository
    ) {}

    /** @return array<int, SettingEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(SettingEntity $entity): SettingEntity
    {
        return $this->transaction(fn (): SettingEntity => $this->repository->create($entity));
    }

    public function findById(int $id): SettingEntity
    {
        return $this->repository->findById($id);
    }

    public function update(SettingEntity $entity): SettingEntity
    {
        return $this->transaction(fn (): SettingEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
