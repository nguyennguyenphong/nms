<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Domain\Entities\Donation as DonationEntity;
use App\Admin\Services\Donation\DonationService;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase for immediately confirming and verifying a donation.
 */
class ConfirmDonationUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute quick confirmation on a donation by its code.
     */
    public function execute(string $code, ?int $userId = null): DonationEntity
    {
        $userId ??= (app()->bound('auth') && Auth::id()) ? (int) Auth::id() : 1;

        return $this->service->confirmDonation($code, $userId);
    }
}
