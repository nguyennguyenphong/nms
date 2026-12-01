<?php

namespace App\Modules\Admin\Application\UseCases\DonationFund;

use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use Illuminate\Support\Facades\Auth;

class UpdateDonationFundUseCase
{
    protected DonationFundService $service;

    public function __construct(DonationFundService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = DonationFundDTO::forUpdate(
            data: $data,
            id: $id,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($dto);
    }
}
