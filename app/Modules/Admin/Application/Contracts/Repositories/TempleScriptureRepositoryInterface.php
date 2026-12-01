<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleScriptureRepositoryInterface
{
    /** @return TempleScriptureEntity[] */
    public function getAll(): array;

    public function create(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function findByCode(string $code): TempleScriptureEntity;

    public function update(TempleScriptureEntity $entity): TempleScriptureEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalScriptures(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;

    public function getTotalDownloads(): int;

    public function getTotalViews(): int;
}
