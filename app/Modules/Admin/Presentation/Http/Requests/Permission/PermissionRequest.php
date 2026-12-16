<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
        $this->merge([
            'permission_name' => trim((string) $this->input('permission_name', '')),
            'resource' => mb_strtolower(trim((string) $this->input('resource', ''))),
            'action' => mb_strtolower(trim((string) $this->input('action', ''))),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $resource = (string) $this->input('resource', '');

        return [
            'permission_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('permissions', 'permission_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'resource' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[a-z0-9_-]+$/'],
            'action' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('permissions', 'action')
                    ->where(fn ($query) => $query->where('resource', $resource)->whereNull('deleted_at'))
                    ->ignore($id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'permission_name.required' => trans('admin.validation.required'),
            'permission_name.string' => trans('admin.validation.string'),
            'permission_name.min' => trans('admin.validation.min', ['min' => 2]),
            'permission_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'permission_name.unique' => trans('admin.validation.unique'),
            'resource.required' => trans('admin.validation.required'),
            'resource.string' => trans('admin.validation.string'),
            'resource.min' => trans('admin.validation.min', ['min' => 2]),
            'resource.max' => trans('admin.validation.max255', ['max' => 255]),
            'resource.regex' => trans('admin.permission.validation.identifierFormat'),
            'action.required' => trans('admin.validation.required'),
            'action.string' => trans('admin.validation.string'),
            'action.min' => trans('admin.validation.min', ['min' => 2]),
            'action.max' => trans('admin.validation.max255', ['max' => 255]),
            'action.regex' => trans('admin.permission.validation.identifierFormat'),
            'action.unique' => trans('admin.permission.validation.resourceActionUnique'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max255', ['max' => 255]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
