<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PasswordResetToken;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PasswordResetTokenRequest extends BaseFormRequest
{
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
            'email' => 'nullable|string|email',
            'token' => 'nullable|string',
            'expires_at' => 'nullable|string',
            'used_at' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Trường Email không được để trống.',
            'email.string' => 'Trường Email phải là chuỗi ký tự.',
            'email.email' => 'Trường Email phải là địa chỉ email hợp lệ.',
            'token.required' => 'Trường Token không được để trống.',
            'token.string' => 'Trường Token phải là chuỗi ký tự.',
            'expires_at.required' => 'Trường Expires At không được để trống.',
            'expires_at.string' => 'Trường Expires At phải là chuỗi ký tự.',
            'used_at.required' => 'Trường Used At không được để trống.',
            'used_at.string' => 'Trường Used At phải là chuỗi ký tự.',
        ];
    }
}
