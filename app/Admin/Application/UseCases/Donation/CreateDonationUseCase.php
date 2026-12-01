<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Application\DTOs\Donation\DonationDTO;
use App\Admin\Domain\Entities\Donation as DonationEntity;
use App\Admin\Services\Donation\DonationService;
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
