<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Buddhist;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class BuddhistRequest extends BaseFormRequest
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'full_name.min' => 'Họ và tên quá ngắn.',
            'member_status.required' => 'Vui lòng chọn trạng thái thành viên.',
        ];
    }
}
