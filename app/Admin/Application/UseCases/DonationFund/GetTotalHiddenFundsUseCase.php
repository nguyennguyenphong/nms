<?php

namespace App\Admin\Application\UseCases\DonationFund;

use App\Admin\Services\DonationFund\DonationFundService;

class GetTotalHiddenFundsUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalHiddenFunds();
    }
}
