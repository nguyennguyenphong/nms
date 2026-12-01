<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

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
