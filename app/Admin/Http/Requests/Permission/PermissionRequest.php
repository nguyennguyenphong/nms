<?php

namespace App\Admin\Http\Requests\Permission;

use App\Admin\Http\Requests\BaseFormRequest;

class PermissionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

        ];
    }

    public function messages(): array
    {
        return [

        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
