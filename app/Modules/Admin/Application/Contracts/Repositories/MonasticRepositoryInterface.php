<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MonasticRepositoryInterface
{
    /** @return MonasticEntity[] */
    public function getAll(): array;

    public function create(MonasticEntity $entity): MonasticEntity;

    public function findByCode(string $code): MonasticEntity;

    public function update(MonasticEntity $entity): MonasticEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalMonastics(): int;

    public function getTotalRecords(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
