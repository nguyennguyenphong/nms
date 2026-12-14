<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Role;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class RoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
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

    /**
     * @return array<string, mixed>
     */
    private function updateRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
