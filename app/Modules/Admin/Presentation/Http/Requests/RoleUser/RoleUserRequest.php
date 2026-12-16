<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleUser;

use App\Models\RoleUser;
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
        $roleId = $this->input('role_id');
        $isActivating = $this->boolean('is_active');
        $existing = $id !== null ? RoleUser::query()->whereKey($id)->first() : null;

        $userExistsRule = Rule::exists('users', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $userId !== (int) $existing->user_id) {
            $userExistsRule->where('is_active', true);
        }

        $roleExistsRule = Rule::exists('role', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $roleId !== (int) $existing->role_id) {
            $roleExistsRule->where('is_active', true);
        }

        return [
            'user_id' => ['required', 'integer', $userExistsRule],
            'role_id' => [
                'required',
                'integer',
                $roleExistsRule,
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
