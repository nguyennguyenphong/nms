<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Permissions;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PermissionsRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'permission_name' => 'nullable|string',
            'description' => 'nullable|string',
            'resource' => 'nullable|string',
            'action' => 'nullable|string',
            'is_active' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'permission_name.required' => 'Trường Permission Name không được để trống.',
            'permission_name.string' => 'Trường Permission Name phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'resource.required' => 'Trường Resource không được để trống.',
            'resource.string' => 'Trường Resource phải là chuỗi ký tự.',
            'action.required' => 'Trường Action không được để trống.',
            'action.string' => 'Trường Action phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
