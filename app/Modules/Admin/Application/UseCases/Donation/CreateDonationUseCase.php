<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use Illuminate\Support\Facades\Auth;

class CreateDonationUseCase
{
    public function __construct(private readonly DonationService $service) {}

    public function execute(array $data): DonationEntity
    {
        $dto = DonationDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
