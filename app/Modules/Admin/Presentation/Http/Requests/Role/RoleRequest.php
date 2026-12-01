<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    private function storeRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'display_name' => 'required|string|unique:roles,display_name|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ];
    }

    private function updateRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
