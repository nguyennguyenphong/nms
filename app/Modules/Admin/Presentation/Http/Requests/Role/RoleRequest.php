<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Role;

use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active', 'is_system']);
        $this->merge([
            'role_name' => trim((string) $this->input('role_name', '')),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'role_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('role', 'role_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'is_system' => ['nullable', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $roleName = trim((string) $this->input('role_name', ''));
            if ($roleName === '') {
                return;
            }

            $id = $this->route('id');
            $lower = mb_strtolower($roleName);

            $caseCollision = Role::query()
                ->whereRaw('LOWER(role_name) = ?', [$lower])
                ->when($id !== null, static fn ($q) => $q->where('id', '!=', (int) $id))
                ->exists();

            if ($caseCollision && ! $validator->errors()->has('role_name')) {
                $validator->errors()->add('role_name', trans('admin.validation.unique'));
            }

            $actor = Auth::guard('admin')->user();
            $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');
            if ($lower === 'superadmin' && ! $isSuperadmin) {
                $validator->errors()->add('role_name', trans('admin.role.messages.onlySuperadminCanManageSuperadmin'));
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role_name.required' => trans('admin.validation.required'),
            'role_name.string' => trans('admin.validation.string'),
            'role_name.min' => trans('admin.validation.min', ['min' => 2]),
            'role_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'role_name.unique' => trans('admin.validation.unique'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max255', ['max' => 255]),
            'is_system.boolean' => trans('admin.validation.boolean'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
