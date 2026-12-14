<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\User;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class AssignRoleRequest extends BaseFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'exists:roles,id'],
        ];
    }
}
