<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleNewsRepositoryInterface
{
    /**
     * @return list<TempleNewsEntity>
     */
    public function getAll(): array;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function create(TempleNewsEntity $entity): TempleNewsEntity;

    public function findById(int $id): TempleNewsEntity;

    public function update(TempleNewsEntity $entity): TempleNewsEntity;

    public function delete(int $id): bool;

    public function getTotalNews(): int;

    public function getTotalDeletedNews(): int;

    public function getTotalHiddenNews(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
