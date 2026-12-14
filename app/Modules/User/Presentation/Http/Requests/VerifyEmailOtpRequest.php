<?php

namespace App\Modules\User\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyEmailOtpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'otp' => 'required|digits:6',
        ];
    }
}
