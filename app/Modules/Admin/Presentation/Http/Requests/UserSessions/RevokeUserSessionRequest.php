<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\UserSessions;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class RevokeUserSessionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'reason' => $this->filled('reason') ? trim((string) $this->input('reason')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.string' => trans('admin.validation.string'),
            'reason.max' => trans('admin.validation.max255', ['max' => 255]),
        ];
    }
}
