<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Presentation\Http\Requests\Concerns\HasTurnstileValidation;

class ForgotPasswordRequest extends BaseFormRequest
{
    use HasTurnstileValidation;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->prepareTurnstileInput();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            ...$this->turnstileRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email không được để trống.',
            'email.email' => 'Email không đúng định dạng.',
            ...$this->turnstileMessages(),
        ];
    }
}
