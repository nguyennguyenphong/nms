<?php

namespace App\Admin\Application\UseCases\DonationFund;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Admin\Services\DonationFund\DonationFundService;
use Illuminate\Support\Facades\Auth;

class UpdateDonationFundUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = DonationFundDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($dto);
    }
}
