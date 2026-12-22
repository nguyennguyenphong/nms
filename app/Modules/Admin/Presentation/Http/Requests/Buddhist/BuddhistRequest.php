<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Buddhist;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class BuddhistRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $skills = $this->input('volunteer_skills');
        if (is_string($skills)) {
            $decoded = json_decode($skills, true);
            $skills = is_array($decoded)
                ? $decoded
                : array_filter(array_map('trim', explode(',', $skills)), static fn (string $v): bool => $v !== '');
        } elseif (is_array($skills)) {
            $skills = array_values(array_filter(
                array_map(static fn (mixed $item): string => is_string($item) ? trim($item) : '', $skills),
                static fn (string $v): bool => $v !== ''
            ));
        }

        $this->merge([
            'user_id' => $this->filled('user_id') ? (int) $this->input('user_id') : null,
            'dharma_name' => $this->filled('dharma_name') ? trim((string) $this->input('dharma_name')) : null,
            'full_name' => $this->filled('full_name') ? trim((string) $this->input('full_name')) : '',
            'gender' => $this->filled('gender') ? trim((string) $this->input('gender')) : null,
            'address' => $this->filled('address') ? trim((string) $this->input('address')) : null,
            'city' => $this->filled('city') ? trim((string) $this->input('city')) : null,
            'ward' => $this->filled('ward') ? trim((string) $this->input('ward')) : null,
            'refuge_master' => $this->filled('refuge_master') ? trim((string) $this->input('refuge_master')) : null,
            'refuge_certificate_number' => $this->filled('refuge_certificate_number') ? trim((string) $this->input('refuge_certificate_number')) : null,
            'occupation' => $this->filled('occupation') ? trim((string) $this->input('occupation')) : null,
            'education_level' => $this->filled('education_level') ? trim((string) $this->input('education_level')) : null,
            'url_qualification' => $this->filled('url_qualification') ? trim((string) $this->input('url_qualification')) : null,
            'volunteer_skills' => is_array($skills) ? $skills : null,
            'has_taken_refuge' => $this->normalizeBooleanInput($this->input('has_taken_refuge', false)),
            'member_status' => $this->normalizeBooleanInput($this->input('member_status', true)),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        $hasTakenRefuge = (bool) $this->input('has_taken_refuge', false);
        $refugeDateRules = [$hasTakenRefuge ? 'required' : 'nullable', 'date', 'before_or_equal:today'];
        if ($this->filled('date_of_birth')) {
            $refugeDateRules[] = 'after_or_equal:date_of_birth';
        }
        $refugeMasterRules = [$hasTakenRefuge ? 'required' : 'nullable', 'string', 'max:255'];

        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('buddhists', 'user_id')->ignore($id),
            ],
            'dharma_name' => ['nullable', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'address' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:100'],
            'has_taken_refuge' => ['required', 'boolean'],
            'refuge_date' => $refugeDateRules,
            'refuge_master' => $refugeMasterRules,
            'refuge_certificate_number' => ['nullable', 'string', 'max:50'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'education_level' => ['nullable', 'string', 'max:100'],
            'volunteer_skills' => ['nullable', 'array'],
            'volunteer_skills.*' => ['string', 'max:100'],
            'url_qualification' => [
                'nullable',
                'string',
                'max:255',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || $value === '') {
                        return;
                    }

                    $isStoragePath = str_starts_with(ltrim($value, '/'), 'storage/');
                    $isHttpUrl = filter_var($value, FILTER_VALIDATE_URL) !== false
                        && preg_match('/^https?:\/\//i', $value) === 1;

                    if (! $isStoragePath && ! $isHttpUrl) {
                        $fail(trans('admin.validation.url'));
                    }
                },
            ],
            'member_status' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => trans('admin.validation.required'),
            'user_id.integer' => trans('admin.validation.integer'),
            'user_id.exists' => trans('admin.validation.exists'),
            'user_id.unique' => trans('admin.validation.unique'),
            'dharma_name.string' => trans('admin.validation.string'),
            'dharma_name.max' => trans('admin.validation.max100', ['max' => 100]),
            'full_name.required' => trans('admin.validation.required'),
            'full_name.string' => trans('admin.validation.string'),
            'full_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'date_of_birth.date' => trans('admin.validation.date'),
            'date_of_birth.before_or_equal' => trans('admin.validation.beforeOrEqualToday'),
            'gender.in' => trans('admin.validation.in'),
            'address.max' => trans('admin.validation.max2000', ['max' => 2000]),
            'city.max' => trans('admin.validation.max100', ['max' => 100]),
            'ward.max' => trans('admin.validation.max100', ['max' => 100]),
            'has_taken_refuge.required' => trans('admin.validation.required'),
            'has_taken_refuge.boolean' => trans('admin.validation.boolean'),
            'refuge_date.required' => trans('admin.validation.required'),
            'refuge_date.date' => trans('admin.validation.date'),
            'refuge_date.before_or_equal' => trans('admin.validation.beforeOrEqualToday'),
            'refuge_date.after_or_equal' => trans('admin.validation.afterOrEqual'),
            'refuge_master.max' => trans('admin.validation.max255', ['max' => 255]),
            'refuge_certificate_number.max' => trans('admin.validation.max50', ['max' => 50]),
            'occupation.max' => trans('admin.validation.max255', ['max' => 255]),
            'education_level.max' => trans('admin.validation.max100', ['max' => 100]),
            'volunteer_skills.*.max' => trans('admin.validation.max100', ['max' => 100]),
            'url_qualification.url' => trans('admin.validation.url'),
            'url_qualification.max' => trans('admin.validation.max255', ['max' => 255]),
            'member_status.required' => trans('admin.validation.required'),
            'member_status.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
