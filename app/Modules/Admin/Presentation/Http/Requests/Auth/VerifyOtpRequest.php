<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Auth;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class VerifyOtpRequest extends BaseFormRequest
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
            'otp' => ['required', 'string', 'digits:6'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'otp.required' => 'Mã OTP không được để trống.',
            'otp.digits' => 'Mã OTP phải gồm đúng 6 chữ số.',
        ];
    }
}
