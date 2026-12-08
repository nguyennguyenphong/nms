<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface TempleNotificationCategoryRepositoryInterface
{
    /** @return list<TempleNotificationCategoryEntity> */
    public function getAll(bool $onlyActive = false): array;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getActive(): array;

    public function create(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function findById(int $id): TempleNotificationCategoryEntity;

    public function update(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?TempleNotificationCategoryEntity;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getAvailableParents(?int $excludeId = null): array;

    /** @return list<TempleNotificationCategoryEntity> */
    public function getChildCategories(int $parentId): array;

    /** @return list<array{id: int, title: string}> */
    public function getAssociatedCampaigns(int $categoryId): array;

    public function getMaxDisplayOrder(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;
}
