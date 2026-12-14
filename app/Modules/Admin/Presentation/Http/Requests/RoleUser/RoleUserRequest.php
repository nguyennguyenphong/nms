<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleUser;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class RoleUserRequest extends BaseFormRequest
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
            'user_id' => 'nullable|integer',
            'role_id' => 'nullable|integer',
            'assigned_at' => 'nullable|string',
            'assigned_by' => 'nullable|integer',
            'revoked_at' => 'nullable|string',
            'revoked_by' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'role_id.required' => 'Trường Role Id không được để trống.',
            'role_id.integer' => 'Trường Role Id phải là số nguyên.',
            'assigned_at.required' => 'Trường Assigned At không được để trống.',
            'assigned_at.string' => 'Trường Assigned At phải là chuỗi ký tự.',
            'assigned_by.required' => 'Trường Assigned By không được để trống.',
            'assigned_by.integer' => 'Trường Assigned By phải là số nguyên.',
            'revoked_at.required' => 'Trường Revoked At không được để trống.',
            'revoked_at.string' => 'Trường Revoked At phải là chuỗi ký tự.',
            'revoked_by.required' => 'Trường Revoked By không được để trống.',
            'revoked_by.integer' => 'Trường Revoked By phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
        ];
    }
}
