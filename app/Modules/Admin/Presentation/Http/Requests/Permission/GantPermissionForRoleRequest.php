<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;

class GantPermissionForRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // or check policy
    }

    // Validation rules
    public function rules(): array
    {
        return [
            'role_id' => ['required', 'exists:roles,id'],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['exists:permissions,id'],
        ];
    }

    // Custom validation messages
    public function messages(): array
    {
        return [
            'role_id.required' => 'Vui lòng chọn vai trò',
            'permissions.required' => 'Vui lòng chọn ít nhất một quyền',
            'permissions.min' => 'Vui lòng chọn ít nhất một quyền',
        ];
    }
}
