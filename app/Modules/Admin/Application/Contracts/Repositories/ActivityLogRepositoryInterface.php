<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

/**
 * @extends BaseRepositoryInterface<ActivityLogEntity>
 */
interface ActivityLogRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, ActivityLogEntity>
     */
    public function getAll(): array;

    public function create(ActivityLogEntity $entity): ActivityLogEntity;

    public function findById(int $id): ActivityLogEntity;

    public function update(ActivityLogEntity $entity): ActivityLogEntity;

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): void;
}
