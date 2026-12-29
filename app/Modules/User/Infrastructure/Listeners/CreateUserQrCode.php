<?php

declare(strict_types=1);

namespace App\Modules\User\Infrastructure\Listeners;

use App\Modules\Common\Infrastructure\Jobs\GenerateUserQrCodeJob;
use App\Modules\User\Infrastructure\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateUserQrCode implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the user registered event by queuing async base64 QR generation
     * from the user's username into users.image_qr.
     */
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;

        if (! empty($user->image_qr)) {
            return;
        }

        GenerateUserQrCodeJob::dispatch($user->id)->afterCommit();
    }
}
