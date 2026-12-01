<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Services\Donation\DonationService;

class GetTotalConfirmedDonationsUseCase
{
    protected DonationService $service;

    public function __construct(DonationService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalConfirmedDonations();
    }
}
