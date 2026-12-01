<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'otp' => ['required', 'string', 'size:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.required' => 'Mã OTP không được để trống.',
            'otp.size' => 'Mã OTP phải có độ dài đúng 6 ký tự.',
        ];
    }
}
