<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RoleMenuPermissions;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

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
                    ->where(fn ($q) => $q->where('role_id', $roleId)->whereNull('deleted_at'))
                    ->ignore($id),
            ],
            'can_view' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
