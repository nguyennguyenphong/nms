<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAbbot;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleAbbotRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['is_current', 'is_published', 'status', 'remove_avatar'] as $field) {
            if ($this->exists($field)) {
                $this->merge([$field => $this->normalizeBooleanInput($this->input($field))]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dharma_name.required' => trans('admin.validation.required'),
            'dharma_name.string' => trans('admin.validation.string'),
            'dharma_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'dharma_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'han_nom_name.max' => trans('admin.validation.max150', ['max' => 150]),
            'full_name.required' => trans('admin.validation.required'),
            'full_name.string' => trans('admin.validation.string'),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'full_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'date_of_birth.required' => trans('admin.validation.required'),
            'date_of_birth.integer' => trans('admin.validation.integer'),
            'date_of_birth.min' => trans('admin.validation.min1800', ['min' => 1800]),
            'date_of_birth.max' => trans('admin.validation.maxYear', ['max' => now()->year]),
            'home_town.string' => trans('admin.validation.string'),
            'home_town.max' => trans('admin.validation.max255', ['max' => 255]),
            'ordination_year.integer' => trans('admin.validation.integer'),
            'ordination_year.min' => trans('admin.validation.min1800', ['min' => 1800]),
            'ordination_year.max' => trans('admin.validation.maxYear', ['max' => now()->year]),
            'date_of_death.integer' => trans('admin.validation.integer'),
            'date_of_death.min' => trans('admin.validation.min1800', ['min' => 1800]),
            'date_of_death.max' => trans('admin.validation.maxYear', ['max' => now()->year]),
            'tenure_start_year.integer' => trans('admin.validation.integer'),
            'tenure_end_year.integer' => trans('admin.validation.integer'),
            'monastic_id.exists' => trans('admin.validation.exists'),
            'status.boolean' => trans('admin.validation.boolean'),
            'is_published.required' => trans('admin.validation.required'),
            'is_published.boolean' => trans('admin.validation.boolean'),
            'avatar.image' => trans('admin.validation.image'),
            'avatar.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, png, jpg, webp']),
            'avatar.max' => trans('admin.validation.maxFileSize', ['max' => '2 MB']),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $birth = (int) $this->date_of_birth;
            $ordination = $this->ordination_year ? (int) $this->ordination_year : null;
            $death = $this->date_of_death ? (int) $this->date_of_death : null;
            $tenureStart = $this->tenure_start_year ? (int) $this->tenure_start_year : null;
            $tenureEnd = $this->tenure_end_year ? (int) $this->tenure_end_year : null;

            if ($ordination !== null && $birth >= $ordination) {
                $validator->errors()->add(
                    'ordination_year',
                    trans('admin.validation.abbotOrdinationAfterBirth')
                );
            }

            if ($death !== null) {
                if ($birth >= $death) {
                    $validator->errors()->add(
                        'date_of_death',
                        trans('admin.validation.abbotDeathAfterBirth')
                    );
                }

                if ($ordination !== null && $ordination >= $death) {
                    $validator->errors()->add(
                        'date_of_death',
                        trans('admin.validation.abbotDeathAfterOrdination')
                    );
                }
            }

            if ($tenureStart !== null && $tenureStart < $birth) {
                $validator->errors()->add(
                    'tenure_start_year',
                    trans('admin.validation.abbotTenureStartAfterBirth')
                );
            }

            if ($tenureStart !== null && $tenureEnd !== null && $tenureEnd < $tenureStart) {
                $validator->errors()->add(
                    'tenure_end_year',
                    trans('admin.validation.abbotTenureEndAfterStart')
                );
            }
        });
    }

    private function storeRules(): array
    {
        return [
            'dharma_name' => 'required|string|max:255|min:2',
            'han_nom_name' => 'nullable|string|max:150',
            'full_name' => 'required|string|max:255|min:2',
            'date_of_birth' => [
                'required',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'home_town' => 'nullable|string|max:255',
            'ordination_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'date_of_death' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'tenure' => 'nullable|string|max:255',
            'tenure_start_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'tenure_end_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'is_current' => 'nullable|boolean',
            'achievements' => 'nullable|string',
            'note' => 'nullable|string|max:2000',
            'education' => 'nullable|string|max:255',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'status' => 'nullable|boolean',
            'is_published' => 'required|boolean',
            'avatar' => $this->hasFile('avatar') ? 'file|image|mimes:jpeg,png,jpg,webp|max:2048' : 'nullable|string',
            'remove_avatar' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
        ];
    }

    private function updateRules(): array
    {
        return [
            'dharma_name' => 'required|string|max:255|min:2',
            'han_nom_name' => 'nullable|string|max:150',
            'full_name' => 'required|string|max:255|min:2',
            'date_of_birth' => [
                'required',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'home_town' => 'nullable|string|max:255',
            'ordination_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'date_of_death' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'tenure' => 'nullable|string|max:255',
            'tenure_start_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'tenure_end_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'is_current' => 'nullable|boolean',
            'achievements' => 'nullable|string',
            'note' => 'nullable|string|max:2000',
            'education' => 'nullable|string|max:255',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'status' => 'nullable|boolean',
            'is_published' => 'required|boolean',
            'avatar' => $this->hasFile('avatar') ? 'file|image|mimes:jpeg,png,jpg,webp|max:2048' : 'nullable|string',
            'remove_avatar' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'version' => 'required|integer|min:1',
        ];
    }
}
