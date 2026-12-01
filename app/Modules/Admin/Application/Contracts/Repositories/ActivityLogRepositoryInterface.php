<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

interface ActivityLogRepositoryInterface
{
    /** @return ActivityLogEntity[] */
    public function getAll(): array;

    public function create(ActivityLogEntity $entity): ActivityLogEntity;

    public function findById(int $id): ActivityLogEntity;

    public function update(ActivityLogEntity $entity): ActivityLogEntity;

    public function delete(int $id): bool;

    public function save(array $data): void;
}
