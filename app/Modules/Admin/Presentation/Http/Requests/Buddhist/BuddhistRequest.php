<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Buddhist;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BuddhistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id',
            'dharma_name' => 'nullable|string|max:100',
            'full_name' => 'required|string|max:255|min:2',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'ward' => 'nullable|string|max:100',
            'refuge_date' => 'nullable|date',
            'refuge_master' => 'nullable|string|max:255',
            'refuge_certificate_number' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:255',
            'education_level' => 'nullable|string|max:100',
            'volunteer_skills' => 'nullable|array',
            'url_qualification' => 'nullable|string|max:255',
            'member_status' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'full_name.min' => 'Họ và tên quá ngắn.',
            'member_status.required' => 'Vui lòng chọn trạng thái thành viên.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Đã có lỗi xảy ra, vui lòng kiểm tra lại dữ liệu.';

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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
