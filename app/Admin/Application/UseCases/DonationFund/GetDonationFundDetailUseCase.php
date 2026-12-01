<?php

namespace App\Admin\Application\UseCases\DonationFund;

use App\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Admin\Services\DonationFund\DonationFundService;

class GetDonationFundDetailUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): DonationFundEntity
    {
        return $this->service->findByCode($code);
    }
}
