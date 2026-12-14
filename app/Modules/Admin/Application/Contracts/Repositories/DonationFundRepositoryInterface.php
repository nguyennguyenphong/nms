<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\OrderableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;

/**
 * @extends BaseRepositoryInterface<DonationFundEntity>
 */
interface DonationFundRepositoryInterface extends BaseRepositoryInterface, OrderableRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface
{
    /**
     * @return array<int, DonationFundEntity>
     */
    public function getAll(): array;

    public function create(DonationFundEntity $entity): DonationFundEntity;

    public function findById(int $id): DonationFundEntity;

    public function update(DonationFundEntity $entity): DonationFundEntity;

    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity;

    public function getTotalFunds(): int;

    public function getTotalActiveFunds(): int;

    public function getTotalDeletedFunds(): int;

    public function getTotalHiddenFunds(): int;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    /**
     * @return array<int, array{id: int, title: string}>
     */
    public function getDeleteDependencies(int $id): array;

    public function cascadeDeleteDonations(int $id): void;
}
