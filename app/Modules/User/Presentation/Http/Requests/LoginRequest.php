<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Requests;

use App\Modules\Common\Presentation\Http\Requests\Concerns\HasTurnstileValidation;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    use HasTurnstileValidation;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
            'remember' => ['sometimes', 'boolean'],
            ...$this->turnstileRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...$this->turnstileMessages(),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->prepareTurnstileInput();
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'remember' => $this->boolean('remember'),
        ]);
    }
}
