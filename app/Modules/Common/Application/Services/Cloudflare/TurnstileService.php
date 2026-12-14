<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Cloudflare;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Verifies Cloudflare Turnstile bot-protection tokens for Admin and User flows.
 */
class TurnstileService
{
    public function isEnabled(): bool
    {
        return filter_var(
            config('services.cloudflare.turnstile.enabled', false),
            FILTER_VALIDATE_BOOLEAN
        );
    }

    public function siteKey(): ?string
    {
        $siteKey = config('services.cloudflare.turnstile.site_key');

        return is_string($siteKey) && trim($siteKey) !== '' ? trim($siteKey) : null;
    }

    public function verify(
        string $token,
        ?string $ipAddress = null
    ): bool {
        if (! $this->isEnabled()) {
            return true;
        }

        $secretKey = config('services.cloudflare.turnstile.secret_key');

        if (! is_string($secretKey) || trim($secretKey) === '') {
            Log::error('Cloudflare Turnstile secret key is missing.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post(
                    (string) config('services.cloudflare.turnstile.verify_url'),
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
        } catch (Throwable $exception) {
            Log::warning(
                'Cloudflare Turnstile verification failed.',
                ['message' => $exception->getMessage()]
            );

            return false;
        }
    }
}
