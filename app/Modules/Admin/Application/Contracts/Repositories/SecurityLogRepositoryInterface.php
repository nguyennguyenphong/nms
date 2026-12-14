<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;

/**
 * @extends BaseRepositoryInterface<SecurityLogEntity>
 */
interface SecurityLogRepositoryInterface extends BaseRepositoryInterface
{
    public function create(SecurityLogEntity $entity): SecurityLogEntity;

    public function findById(int $id): SecurityLogEntity;

    public function update(SecurityLogEntity $entity): SecurityLogEntity;

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): void;
}
