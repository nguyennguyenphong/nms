<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use Illuminate\Support\Facades\Auth;

class UpdateDonationUseCase
{
    public function __construct(private readonly DonationService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = DonationDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
