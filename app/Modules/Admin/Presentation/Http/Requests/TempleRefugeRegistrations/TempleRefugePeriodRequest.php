<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations;

use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TempleRefugePeriodRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_open', 'is_active']);
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'title' => trim((string) $this->input('title', '')),
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null,
            'ceremony_date' => (string) $this->input('ceremony_date', ''),
            'registration_start_at' => $this->filled('registration_start_at') ? (string) $this->input('registration_start_at') : null,
            'registration_end_at' => $this->filled('registration_end_at') ? (string) $this->input('registration_end_at') : null,
            'max_participants' => $this->filled('max_participants') ? (int) $this->input('max_participants') : null,
            'refuge_master' => $this->filled('refuge_master') ? trim((string) $this->input('refuge_master')) : null,
            'location' => $this->filled('location') ? trim((string) $this->input('location')) : null,
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('periodId');

        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_refuge_periods', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'ceremony_date' => ['required', 'date', 'after_or_equal:today'],
            'registration_start_at' => ['nullable', 'date'],
            'registration_end_at' => ['nullable', 'date', 'after_or_equal:registration_start_at'],
            'max_participants' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'refuge_master' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_open' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $id = $this->route('id') ?? $this->route('periodId');
            $max = $this->input('max_participants');

            if ($id !== null && $max !== null) {
                $activeCount = TempleRefugeRegistration::query()
                    ->where('period_id', (int) $id)
                    ->where('status', '!=', 'cancelled')
                    ->count();

                if ((int) $max < $activeCount) {
                    $validator->errors()->add('max_participants', trans('admin.templeRefugePeriods.maxBelowRegistered', ['count' => $activeCount]));
                }
            }

            $slug = trim((string) ($this->input('slug') ?? ''));
            if ($id !== null && $slug !== '') {
                $trashedConflict = TempleRefugePeriod::withTrashed()
                    ->where('slug', $slug)
                    ->where('id', '!=', (int) $id)
                    ->whereNotNull('deleted_at')
                    ->exists();

                if ($trashedConflict) {
                    $validator->errors()->add('slug', trans('admin.validation.unique'));
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => trans('admin.validation.required'),
            'title.min' => trans('admin.validation.min3', ['min' => 3]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.regex' => trans('admin.templeRefugeRegistrations.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
            'ceremony_date.required' => trans('admin.validation.required'),
            'ceremony_date.date' => trans('admin.validation.date'),
            'ceremony_date.after_or_equal' => trans('admin.templeRefugeRegistrations.ceremonyDateNotInPast'),
            'registration_end_at.after_or_equal' => trans('admin.templeRefugeRegistrations.periodEndAfterStart'),
            'max_participants.integer' => trans('admin.validation.integer'),
            'max_participants.min' => trans('admin.validation.min1', ['min' => 1]),
            'is_open.required' => trans('admin.validation.required'),
            'is_open.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
