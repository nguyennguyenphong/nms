<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ConfirmPasswordRequest extends BaseFormRequest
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
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'password.required' => 'Mật khẩu mới không được để trống.',
            'password.min' => 'Mật khẩu phải chứa ít nhất 8 ký tự.',
            'password_confirmation.required' => 'Vui lòng xác nhận mật khẩu mới.',
            'password_confirmation.same' => 'Xác nhận mật khẩu không trùng khớp.',
        ];
    }
}
