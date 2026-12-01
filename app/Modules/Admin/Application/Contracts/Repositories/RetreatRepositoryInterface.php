<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RetreatRepositoryInterface
{
    /** @return RetreatEntity[] */
    public function getAll(): array;

    public function create(RetreatEntity $entity): RetreatEntity;

    public function findByCode(string $code): RetreatEntity;

    public function update(RetreatEntity $entity): RetreatEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalRetreats(): int;

    public function getTotalDeletedRetreats(): int;

    public function getTotalHiddenRetreats(): int;

    public function getTotalOngoingRetreats(): int;
}
