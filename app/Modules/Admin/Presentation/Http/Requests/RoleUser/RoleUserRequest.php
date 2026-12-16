<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleUser;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class RoleUserRequest extends BaseFormRequest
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
        $userId = $this->input('user_id');

        return [
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'role_id' => [
                'required',
                'integer',
                Rule::exists('role', 'id')->whereNull('deleted_at'),
                Rule::unique('role_user', 'role_id')
                    ->where(fn ($query) => $query->where('user_id', $userId)->whereNull('deleted_at'))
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
            'user_id.required' => trans('admin.validation.required'),
            'user_id.integer' => trans('admin.validation.integer'),
            'user_id.exists' => trans('admin.validation.exists'),
            'role_id.required' => trans('admin.validation.required'),
            'role_id.integer' => trans('admin.validation.integer'),
            'role_id.exists' => trans('admin.validation.exists'),
            'role_id.unique' => trans('admin.roleUser.validation.uniqueAssignment'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
