<?php

namespace App\Modules\User\Presentation\Http\Requests\User;

use App\Modules\Common\Presentation\Http\Requests\Concerns\HasTurnstileValidation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
    use HasTurnstileValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->prepareTurnstileInput();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                'min:8',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
            ...$this->turnstileRules(),
        ];
    }

    /**
     * Summary of messages
     *
     * @return array{email.email: string, email.max: string, email.required: string, email.string: string, email.unique: string, password.confirmed: string, password.min: string, password.regex: string, password.required: string, password.string: string, username.max: string, username.required: string, username.string: string}
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng nhập họ và tên.',
            'username.string' => 'Họ và tên phải là một chuỗi ký tự hợp lệ.',
            'username.max' => 'Họ và tên không được vượt quá 100 ký tự.',

            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.string' => 'Email phải là một chuỗi ký tự hợp lệ.',
            'email.email' => 'Địa chỉ email không đúng định dạng (Ví dụ: vidu@email.com).',
            'email.max' => 'Email không được vượt quá 255 ký tự.',
            'email.unique' => 'Email này đã tồn tại trên hệ thống, vui lòng sử dụng email khác.',

            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.string' => 'Mật khẩu phải là một chuỗi ký tự hợp lệ.',
            'password.confirmed' => 'Xác nhận mật khẩu không trùng khớp.',
            'password.min' => 'Mật khẩu phải có độ dài tối thiểu là 8 ký tự.',
            'password.regex' => 'Mật khẩu phải bao gồm cả chữ cái và chữ số để đảm bảo bảo mật.',
        ];
    }

    /**
     * Handle a failed validation attempt and flash custom toast metadata.
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }
}
