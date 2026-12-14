<?php

declare(strict_types=1);

namespace App\Modules\Common\Presentation\Http\Rules\Cloudflare;

use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates a Cloudflare Turnstile response token when Turnstile protection is enabled.
 */
class ValidTurnstile implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        $service = app(TurnstileService::class);

        if (! $service->isEnabled()) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Vui lòng xác minh bảo mật.');

            return;
        }

        if (strlen($value) > 2048) {
            $fail('Mã xác minh không hợp lệ.');

            return;
        }

        if (! $service->verify($value, request()->ip())) {
            $fail('Xác minh bảo mật thất bại. Vui lòng thử lại.');
        }
    }
}
