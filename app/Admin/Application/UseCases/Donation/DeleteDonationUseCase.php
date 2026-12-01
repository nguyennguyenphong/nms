<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Services\Donation\DonationService;

class DeleteDonationUseCase
{
    protected DonationService $service;

    public function __construct(DonationService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
