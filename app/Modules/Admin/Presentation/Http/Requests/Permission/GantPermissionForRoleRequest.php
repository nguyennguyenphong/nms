<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class GantPermissionForRoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true; // or check policy
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role_id' => ['required', 'exists:roles,id'],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['exists:permissions,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role_id.required' => 'Vui lòng chọn vai trò',
            'permissions.required' => 'Vui lòng chọn ít nhất một quyền',
            'permissions.min' => 'Vui lòng chọn ít nhất một quyền',
        ];
    }
}
