<?php

namespace App\Admin\Application\UseCases\DonationFund;

use App\Admin\Services\DonationFund\DonationFundService;

class DeleteDonationFundUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
