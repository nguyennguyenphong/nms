<?php

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use Illuminate\Support\Facades\Auth;

class CreateDonationFundUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): DonationFundEntity
    {
        $dto = DonationFundDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($dto);
    }
}
