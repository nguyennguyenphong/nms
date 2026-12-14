<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\ActiveRecordsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;

/**
 * @extends BaseRepositoryInterface<DharmaVoiceCategoryEntity>
 * @extends ActiveRecordsRepositoryInterface<DharmaVoiceCategoryEntity>
 */
interface DharmaVoiceCategoryRepositoryInterface extends ActiveRecordsRepositoryInterface, BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
    public function getAll(bool $onlyActive = false): array;

    /**
     * @return array<int, DharmaVoiceCategoryEntity>
     */
    public function getActive(): array;

    public function create(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity;

    public function findById(int $id): DharmaVoiceCategoryEntity;

    public function findByDisplayOrder(int $displayOrder): ?DharmaVoiceCategoryEntity;

    public function update(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity;

    public function getTotalCategories(): int;

    public function getTotalActiveCategories(): int;

    public function getTotalDeletedCategories(): int;

    public function getTotalHiddenCategories(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    public function getTotalHiddenData(): int;
}
