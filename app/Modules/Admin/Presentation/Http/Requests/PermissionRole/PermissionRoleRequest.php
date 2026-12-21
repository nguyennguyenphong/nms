<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionRole;

use App\Models\Permission;
use App\Models\PermissionRole;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Closure;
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
        $permissionId = $this->input('permission_id');
        $isActivating = $this->boolean('is_active');
        $existing = $id !== null ? PermissionRole::query()->whereKey($id)->first() : null;

        $roleExistsRule = Rule::exists('role', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $roleId !== (int) $existing->role_id) {
            $roleExistsRule->where('is_active', true);
        }

        $permissionExistsRule = Rule::exists('permissions', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $permissionId !== (int) $existing->permission_id) {
            $permissionExistsRule->where('is_active', true);
        }

        return [
            'role_id' => ['required', 'integer', $roleExistsRule],
            'permission_id' => [
                'required',
                'integer',
                $permissionExistsRule,
                Rule::unique('permission_role', 'permission_id')
                    ->where(fn ($query) => $query->where('role_id', $roleId)->whereNull('deleted_at'))
                    ->ignore($id),
                function (string $attribute, mixed $value, Closure $fail) use ($roleId, $id): void {
                    if (! is_numeric($roleId) || ! is_numeric($value)) {
                        return;
                    }

                    $targetPermission = Permission::query()
                        ->whereKey((int) $value)
                        ->first(['id', 'resource', 'action']);

                    if ($targetPermission === null) {
                        return;
                    }

                    $aliases = AdminAuthorizationService::expandResourceAliases($targetPermission->resource);
                    $hasSameResourceAction = PermissionRole::query()
                        ->where('role_id', (int) $roleId)
                        ->when($id !== null, static fn ($query) => $query->where('id', '!=', (int) $id))
                        ->whereHas('permission', static function ($query) use ($aliases, $targetPermission): void {
                            $query->whereIn('resource', $aliases)
                                ->where('action', $targetPermission->action);
                        })
                        ->exists();

                    if ($hasSameResourceAction) {
                        $fail(trans('admin.permissionRole.validation.uniqueResourceAction'));
                    }
                },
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
