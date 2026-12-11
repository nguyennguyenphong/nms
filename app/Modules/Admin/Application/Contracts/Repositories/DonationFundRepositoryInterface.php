<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface DonationFundRepositoryInterface
{
    /** @return DonationFundEntity[] */
    public function getAll(): array;

    public function create(DonationFundEntity $entity): DonationFundEntity;

    public function findById(int $id): DonationFundEntity;

    public function update(DonationFundEntity $entity): DonationFundEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity;

    public function getTotalFunds(): int;

    public function getTotalActiveFunds(): int;

    public function getTotalDeletedFunds(): int;

    public function getTotalHiddenFunds(): int;

    public function getMaxDisplayOrder(): int;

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
