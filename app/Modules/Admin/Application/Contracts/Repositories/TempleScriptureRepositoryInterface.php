<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleScriptureRepositoryInterface
{
    /** @return TempleScriptureEntity[] */
    public function getAll(): array;

    public function create(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function findById(int $id): TempleScriptureEntity;

    public function update(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalScriptures(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;

    public function getTotalDownloads(): int;

    public function getTotalViews(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, totalDownloads: int, totalViews: int}
     */
    public function getStats(): array;
}
