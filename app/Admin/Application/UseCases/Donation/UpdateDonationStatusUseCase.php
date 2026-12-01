<?php

namespace App\Admin\Application\UseCases\Donation;

use App\Admin\Domain\Entities\Donation as DonationEntity;
use App\Admin\Services\Donation\DonationService;
use Illuminate\Support\Facades\Auth;

/**
 * UseCase for updating the status of a donation.
 */
class UpdateDonationStatusUseCase
{
    public function __construct(private readonly DonationService $service) {}

    /**
     * Execute status update on a donation by its code.
     */
    public function execute(string $code, string $status, ?int $userId = null, ?int $version = null): DonationEntity
    {
        $userId ??= (app()->bound('auth') && Auth::id()) ? (int) Auth::id() : 1;

        if ($version !== null) {
            return $this->service->updateStatus($code, $status, $userId, $version);
        }

        return $this->service->updateStatus($code, $status, $userId);
    }
}
