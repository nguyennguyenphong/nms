<?php

namespace App\Modules\Common\Presentation\Http\Rules\Cloudflare;

use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTurnstile implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (! is_string($value) || $value === '') {
            $fail('Vui lòng xác minh bảo mật.');

            return;
        }

        if (strlen($value) > 2048) {
            $fail('Mã xác minh không hợp lệ.');

            return;
        }

        $service = app(TurnstileService::class);

        if (! $service->verify(
            $value,
            request()->ip()
        )) {
            $fail('Xác minh bảo mật thất bại. Vui lòng thử lại.');
        }
    }
}
