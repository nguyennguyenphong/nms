<?php

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionRole;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PermissionRoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id' => 'nullable|integer',
            'permission_id' => 'nullable|integer',
            'is_active' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Trường Role Id không được để trống.',
            'role_id.integer' => 'Trường Role Id phải là số nguyên.',
            'permission_id.required' => 'Trường Permission Id không được để trống.',
            'permission_id.integer' => 'Trường Permission Id phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
