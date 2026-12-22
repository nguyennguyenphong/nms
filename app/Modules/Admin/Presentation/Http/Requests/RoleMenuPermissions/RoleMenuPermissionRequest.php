<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleMenuPermissions;

use App\Models\Role;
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

        return [
            'role_id' => ['required', 'integer', Rule::exists('role', 'id')->whereNull('deleted_at')],
            'menu_id' => [
                'required',
                'integer',
                Rule::exists('temple_menus', 'id')->whereNull('deleted_at'),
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

            if ($menu !== null && $menu->guard_name !== 'admin') {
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
        });
    }
}
