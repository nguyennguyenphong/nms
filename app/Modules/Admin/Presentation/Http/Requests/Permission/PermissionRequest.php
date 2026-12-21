<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
        $existing = $id !== null ? Permission::query()->whereKey($id)->first() : null;

        $allowedActions = ['create', 'read', 'update', 'delete'];
        if ($existing !== null && filled($existing->action) && ! in_array($existing->action, $allowedActions, true)) {
            $allowedActions[] = $existing->action;
        }

        $resourceRules = ['required', 'string', 'min:2', 'max:255', 'regex:/^[a-z0-9_-]+$/'];
        $hasActiveModels = SystemModel::query()->where('is_active', true)->exists();
        if ($hasActiveModels && ($existing === null || $resource !== $existing->resource)) {
            $resourceRules[] = Rule::exists('models', 'table_name')->where('is_active', true);
        }

        return [
            'permission_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('permissions', 'permission_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'resource' => $resourceRules,
            'action' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9_-]+$/',
                Rule::in($allowedActions),
                Rule::unique('permissions', 'action')
                    ->where(fn ($query) => $query->where('resource', $resource)->whereNull('deleted_at'))
                    ->ignore($id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $id = $this->route('id');
            $resource = (string) $this->input('resource', '');
            $action = (string) $this->input('action', '');
            $aliases = AdminAuthorizationService::expandResourceAliases($resource);

            if ($resource !== '' && $action !== '') {
                $aliasConflict = Permission::query()
                    ->whereIn('resource', $aliases)
                    ->where('action', $action)
                    ->when($id !== null, static fn ($q) => $q->where('id', '!=', (int) $id))
                    ->exists();

                if ($aliasConflict && ! $validator->errors()->has('action')) {
                    $validator->errors()->add('action', trans('admin.permission.validation.resourceActionUnique'));
                }
            }

            $existing = $id !== null ? Permission::query()->whereKey((int) $id)->first() : null;
            if ($existing !== null && AdminAuthorizationService::isCoreGovernancePermission($existing->resource, $existing->action)) {
                if (! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', trans('admin.permission.messages.cannotDisableCorePermission'));
                }

                $sameResource = in_array($resource, AdminAuthorizationService::expandResourceAliases($existing->resource), true);
                if (! $sameResource || $action !== $existing->action) {
                    $validator->errors()->add('resource', trans('admin.permission.messages.cannotDisableCorePermission'));
                }
            }
        });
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
            'resource.exists' => trans('admin.permission.validation.invalidResource'),
            'action.required' => trans('admin.validation.required'),
            'action.string' => trans('admin.validation.string'),
            'action.min' => trans('admin.validation.min', ['min' => 2]),
            'action.max' => trans('admin.validation.max255', ['max' => 255]),
            'action.regex' => trans('admin.permission.validation.identifierFormat'),
            'action.in' => trans('admin.permission.validation.invalidAction'),
            'action.unique' => trans('admin.permission.validation.resourceActionUnique'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max255', ['max' => 255]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
