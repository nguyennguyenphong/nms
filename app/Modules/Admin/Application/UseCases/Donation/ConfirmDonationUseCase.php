<?php

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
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
