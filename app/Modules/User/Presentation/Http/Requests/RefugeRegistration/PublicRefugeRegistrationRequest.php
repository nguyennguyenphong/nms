<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Requests\RefugeRegistration;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use Illuminate\Validation\Rule;

class PublicRefugeRegistrationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\s+/', '', trim((string) $this->input('phone', ''))) ?? '';

        $this->merge([
            'full_name' => trim((string) $this->input('full_name', '')),
            'gender' => mb_strtolower(trim((string) $this->input('gender', 'male'))),
            'date_of_birth' => (string) $this->input('date_of_birth', ''),
            'phone' => $phone,
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : null,
            'address' => trim((string) $this->input('address', '')),
            'desired_dharma_name' => $this->filled('desired_dharma_name') ? trim((string) $this->input('desired_dharma_name')) : null,
            'note' => $this->filled('note') ? trim((string) $this->input('note')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'gender' => ['required', 'string', Rule::in(TempleRefugeRegistrationRequest::VALID_GENDERS)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+().-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'desired_dharma_name' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => trans('admin.validation.required'),
            'full_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'gender.required' => trans('admin.validation.required'),
            'gender.in' => trans('admin.validation.in'),
            'date_of_birth.required' => trans('admin.validation.required'),
            'date_of_birth.date' => trans('admin.validation.date'),
            'date_of_birth.before' => trans('admin.templeRefugeRegistrations.dobBeforeToday'),
            'phone.required' => trans('admin.validation.required'),
            'phone.min' => trans('admin.validation.min8', ['min' => 8]),
            'phone.max' => trans('admin.validation.max20', ['max' => 20]),
            'phone.regex' => trans('admin.templeRefugeRegistrations.phoneFormat'),
            'email.email' => trans('admin.validation.email'),
            'address.required' => trans('admin.validation.required'),
            'address.max' => trans('admin.validation.max1000', ['max' => 1000]),
            'note.max' => trans('admin.validation.max2000', ['max' => 2000]),
        ];
    }
}
