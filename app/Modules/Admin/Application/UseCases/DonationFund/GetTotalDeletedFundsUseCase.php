<?php

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;

class GetTotalDeletedFundsUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalDeletedFunds();
    }
}
