<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionRole;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PermissionRoleRequest extends BaseFormRequest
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
            'role_id' => 'nullable|integer',
            'permission_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role_id.required' => 'Trường Role Id không được để trống.',
            'role_id.integer' => 'Trường Role Id phải là số nguyên.',
            'permission_id.required' => 'Trường Permission Id không được để trống.',
            'permission_id.integer' => 'Trường Permission Id phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
        ];
    }
}
