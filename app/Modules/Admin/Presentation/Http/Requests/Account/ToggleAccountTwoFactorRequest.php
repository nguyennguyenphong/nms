<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Account;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Facades\Auth;

class ToggleAccountTwoFactorRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['two_factor_enabled']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'two_factor_enabled' => ['required', 'boolean'],
            'current_password' => ['required', 'string', 'current_password:admin'],
        ];
    }
}
