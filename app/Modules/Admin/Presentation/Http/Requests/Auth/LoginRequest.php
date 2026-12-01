<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => __('admin.login.validation.email_required'),
            'email.email' => __('admin.login.validation.email_invalid'),
            'password.required' => __('admin.login.validation.password_required'),
            'password.min' => __('admin.login.validation.password_min'),
        ];
    }
}
