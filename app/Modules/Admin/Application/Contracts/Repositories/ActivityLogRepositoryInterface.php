<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

interface ActivityLogRepositoryInterface
{
    /** @return ActivityLogEntity[] */
    public function getAll(): array;

    public function create(ActivityLogEntity $entity): ActivityLogEntity;

    public function findByCode(string $code): ActivityLogEntity;

    public function update(ActivityLogEntity $entity): ActivityLogEntity;

    public function delete(string $code): bool;

    public function save(array $data): void;
}
