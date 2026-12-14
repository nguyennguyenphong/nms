<?php

declare(strict_types=1);

namespace App\Modules\Common\Presentation\Http\Requests\Concerns;

use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use App\Modules\Common\Presentation\Http\Rules\Cloudflare\ValidTurnstile;

/**
 * Shared Cloudflare Turnstile input normalization and validation rules
 * for both Admin and User FormRequests.
 */
trait HasTurnstileValidation
{
    protected function prepareTurnstileInput(): void
    {
        $token = $this->input('cf_turnstile_response')
            ?? $this->input('cf-turnstile-response')
            ?? $this->input('turnstile_token');

        if ($token !== null) {
            $this->merge([
                'cf_turnstile_response' => $token,
            ]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function turnstileRules(): array
    {
        $isEnabled = app(TurnstileService::class)->isEnabled();

        return [
            'cf_turnstile_response' => $isEnabled
                ? ['required', 'string', new ValidTurnstile]
                : ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function turnstileMessages(): array
    {
        return [
            'cf_turnstile_response.required' => 'Vui lòng xác minh bảo mật.',
        ];
    }
}
