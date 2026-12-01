<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Domain\Entities\Donation as DonationEntity;
use App\Admin\Services\Donation\DonationService;

class GetDonationDetailUseCase
{
    protected DonationService $service;

    public function __construct(DonationService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): DonationEntity
    {
        return $this->service->findByCode($code);
    }
}
