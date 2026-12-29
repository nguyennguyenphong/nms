<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Jobs;

use App\Models\User;
use App\Modules\Common\Application\Services\User\UserQrCodeGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Asynchronously generates a base64 QR code from the user's username
 * and persists it into users.image_qr.
 */
class GenerateUserQrCodeJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public readonly int|string $userId,
        public readonly bool $forceRegenerate = false,
    ) {}

    public function handle(UserQrCodeGenerator $generator): void
    {
        $user = User::query()->whereKey($this->userId)->first();
        if ($user === null || trim((string) $user->username) === '') {
            return;
        }

        if (! $this->forceRegenerate && ! empty($user->image_qr)) {
            return;
        }

        $qrBase64 = $generator->generateBase64ForUser($user);

        $user->forceFill([
            'image_qr' => $qrBase64,
        ])->save();
    }
}
