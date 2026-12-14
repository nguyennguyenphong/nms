<?php

namespace App\Modules\User\Infrastructure\Listeners;

use App\Modules\User\Application\Services\User\QrCodeService;
use App\Modules\User\Infrastructure\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateUserQrCode implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener instance.
     */
    public function __construct(
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Handle the user registered event by creating a unique profile QR code.
     */
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;

        // Idempotency check: Skip if the user already possesses a QR code path
        if ($user->qr_path) {
            return;
        }

        $path = $this->qrCodeService->generate($user);

        // Update user profile using Eloquent encapsulation or Repository if strict
        $user->update([
            'qr_path' => $path,
        ]);
    }
}
