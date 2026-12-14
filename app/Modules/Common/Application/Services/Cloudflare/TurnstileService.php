<?php

namespace App\Modules\Common\Application\Services\Cloudflare;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    public function verify(
        string $token,
        ?string $ipAddress = null
    ): bool {
        $secretKey = config(
            'services.cloudflare.turnstile.secret_key'
        );

        if (! $secretKey) {
            Log::error('Cloudflare Turnstile secret key is missing.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post(
                    config('services.cloudflare.turnstile.verify_url'),
                    [
                        'secret' => $secretKey,
                        'response' => $token,
                        'remoteip' => $ipAddress,
                    ]
                );

            if (! $response->successful()) {
                return false;
            }

            return $response->json('success') === true;
        } catch (\Throwable $exception) {
            Log::warning(
                'Cloudflare Turnstile verification failed.',
                ['message' => $exception->getMessage()]
            );

            return false;
        }
    }
}
