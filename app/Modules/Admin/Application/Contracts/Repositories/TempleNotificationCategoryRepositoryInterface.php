<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TempleNotificationCategoryRepositoryInterface
{
    /** @return TempleNotificationCategoryEntity[] */
    public function getAll(bool $onlyActive = false): array;

    public function getActive(): array;

    public function create(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function findByCode(string $code): TempleNotificationCategoryEntity;

    public function update(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleNotificationCategoryEntity;

    /** @return TempleNotificationCategoryEntity[] */
    public function getAvailableParents(?int $excludeId = null): array;

    public function getMaxDisplayOrder(): int;

    public function getTotalTempleNotificationCategory(): int;

    public function getActiveTempleNotificationCategory(): int;

    public function getInActiveTempleNotificationCategory(): int;

    public function getHiddenTempleNotificationCategory(): int;

    public function getTotalDeletedData(): int;
}
