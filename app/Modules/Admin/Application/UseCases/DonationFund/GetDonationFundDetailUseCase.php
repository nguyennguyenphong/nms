<?php

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;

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
