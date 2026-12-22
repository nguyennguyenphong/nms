<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleRefugePeriodRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_open', 'is_active']);

        $this->merge([
            'title' => trim((string) $this->input('title', '')),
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
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'ceremony_date' => ['required', 'date'],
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => trans('admin.validation.required'),
            'title.min' => trans('admin.validation.min3', ['min' => 3]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'ceremony_date.required' => trans('admin.validation.required'),
            'ceremony_date.date' => trans('admin.validation.date'),
            'registration_end_at.after_or_equal' => trans('admin.templeRefugeRegistrations.periodEndAfterStart'),
            'max_participants.integer' => trans('admin.validation.integer'),
            'max_participants.min' => trans('admin.validation.min1', ['min' => 1]),
            'is_open.required' => trans('admin.validation.required'),
            'is_open.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
