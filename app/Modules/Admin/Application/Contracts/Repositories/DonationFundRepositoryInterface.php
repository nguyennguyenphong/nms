<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DonationFundRepositoryInterface
{
    /** @return DonationFundEntity[] */
    public function getAll(): array;

    public function create(DonationFundEntity $entity): DonationFundEntity;

    public function findByCode(string $code): DonationFundEntity;

    public function update(DonationFundEntity $entity): DonationFundEntity;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity;

    public function getTotalFunds(): int;

    public function getTotalActiveFunds(): int;

    public function getTotalDeletedFunds(): int;

    public function getTotalHiddenFunds(): int;

    public function getMaxDisplayOrder(): int;
}
