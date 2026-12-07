<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

interface SecurityLogRepositoryInterface
{
    /** @return SecurityLogEntity[] */
    public function getAll(): array;

    public function create(SecurityLogEntity $entity): SecurityLogEntity;

    public function findById(int $id): SecurityLogEntity;

    public function update(SecurityLogEntity $entity): SecurityLogEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): void;
}
