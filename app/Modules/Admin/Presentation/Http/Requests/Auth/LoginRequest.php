<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Presentation\Http\Requests\Concerns\HasTurnstileValidation;

class LoginRequest extends BaseFormRequest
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
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['nullable', 'boolean'],
            ...$this->turnstileRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => __('admin.login.validation.email_required'),
            'email.email' => __('admin.login.validation.email_invalid'),
            'password.required' => __('admin.login.validation.password_required'),
            'password.min' => __('admin.login.validation.password_min'),
            ...$this->turnstileMessages(),
        ];
    }
}
