<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleMenuPermissions;

use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RoleMenuPermissionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['can_view', 'is_active']);

        $this->merge([
            'role_id' => (int) $this->input('role_id', 0),
            'menu_id' => (int) $this->input('menu_id', 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $roleId = (int) $this->input('role_id', 0);
        $menuId = (int) $this->input('menu_id', 0);
        $isActivating = $this->boolean('is_active') && $this->boolean('can_view');
        $existing = $id !== null ? RoleMenuPermission::query()->whereKey($id)->first() : null;

        $roleExistsRule = Rule::exists('role', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || $roleId !== (int) $existing->role_id) {
            $roleExistsRule->where('is_active', true);
        }

        $menuExistsRule = Rule::exists('temple_menus', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || $menuId !== (int) $existing->menu_id) {
            $menuExistsRule->where('is_active', true);
        }

        return [
            'role_id' => ['required', 'integer', $roleExistsRule],
            'menu_id' => [
                'required',
                'integer',
                $menuExistsRule,
                Rule::unique('role_menu_permissions', 'menu_id')
                    ->where(static fn ($q) => $q->where('role_id', $roleId)->whereNull('deleted_at'))
                    ->ignore($id),
            ],
            'can_view' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $roleName = Role::query()->whereKey((int) $this->input('role_id'))->value('role_name');
            $actor = Auth::guard('admin')->user();
            $isSuperadmin = $actor instanceof User && $actor->hasRole('superadmin');

            if ($roleName === 'superadmin' && ! $isSuperadmin) {
                $validator->errors()->add('role_id', trans('admin.roleMenuPermissions.superadminProtected'));
            }

            $menu = TempleMenu::query()
                ->whereKey((int) $this->input('menu_id'))
                ->first(['id', 'slug', 'link', 'guard_name']);

            if ($menu !== null && ! in_array($menu->guard_name, ['admin', 'web'], true)) {
                $validator->errors()->add('menu_id', trans('admin.roleMenuPermissions.adminGuardOnly'));
            }

            if (AdminMenuService::isProtectedLockoutMenu($menu)) {
                if (! $this->boolean('can_view')) {
                    $validator->errors()->add('can_view', trans('admin.roleMenuPermissions.cannotDisableProtectedMenu'));
                }
                if (! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', trans('admin.roleMenuPermissions.cannotDisableProtectedMenu'));
                }
            }

            $id = $this->route('id');
            if ($id !== null) {
                $trashedConflict = RoleMenuPermission::withTrashed()
                    ->where('role_id', (int) $this->input('role_id'))
                    ->where('menu_id', (int) $this->input('menu_id'))
                    ->where('id', '!=', (int) $id)
                    ->whereNotNull('deleted_at')
                    ->exists();

                if ($trashedConflict) {
                    $validator->errors()->add('menu_id', trans('admin.validation.unique'));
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
            'role_id.required' => trans('admin.validation.required'),
            'role_id.integer' => trans('admin.validation.integer'),
            'role_id.exists' => trans('admin.validation.exists'),
            'menu_id.required' => trans('admin.validation.required'),
            'menu_id.integer' => trans('admin.validation.integer'),
            'menu_id.exists' => trans('admin.validation.exists'),
            'menu_id.unique' => trans('admin.validation.unique'),
            'can_view.required' => trans('admin.validation.required'),
            'can_view.boolean' => trans('admin.validation.boolean'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
