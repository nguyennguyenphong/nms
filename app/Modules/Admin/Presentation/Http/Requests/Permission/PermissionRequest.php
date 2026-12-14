<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Permission;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PermissionRequest extends BaseFormRequest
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
        return [

        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [

        ];
    }
}
