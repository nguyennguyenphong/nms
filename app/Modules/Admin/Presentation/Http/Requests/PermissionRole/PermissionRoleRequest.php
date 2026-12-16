<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionRole;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class PermissionRoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $roleId = $this->input('role_id');

        return [
            'role_id' => ['required', 'integer', Rule::exists('role', 'id')->whereNull('deleted_at')],
            'permission_id' => [
                'required',
                'integer',
                Rule::exists('permissions', 'id')->whereNull('deleted_at'),
                Rule::unique('permission_role', 'permission_id')
                    ->where(fn ($query) => $query->where('role_id', $roleId)->whereNull('deleted_at'))
                    ->ignore($id),
            ],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role_id.required' => trans('admin.validation.required'),
            'role_id.integer' => trans('admin.validation.integer'),
            'role_id.exists' => trans('admin.validation.exists'),
            'permission_id.required' => trans('admin.validation.required'),
            'permission_id.integer' => trans('admin.validation.integer'),
            'permission_id.exists' => trans('admin.validation.exists'),
            'permission_id.unique' => trans('admin.permissionRole.validation.uniqueAssignment'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
