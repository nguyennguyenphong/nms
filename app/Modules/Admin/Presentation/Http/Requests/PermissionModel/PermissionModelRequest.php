<?php

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionModel;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PermissionModelRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'model_id' => 'nullable|integer',
            'permission_id' => 'nullable|integer',
            'record_id' => 'nullable|integer',
            'is_active' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'model_id.required' => 'Trường Model Id không được để trống.',
            'model_id.integer' => 'Trường Model Id phải là số nguyên.',
            'permission_id.required' => 'Trường Permission Id không được để trống.',
            'permission_id.integer' => 'Trường Permission Id phải là số nguyên.',
            'record_id.required' => 'Trường Record Id không được để trống.',
            'record_id.integer' => 'Trường Record Id phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
