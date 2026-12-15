<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Monastic;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class MonasticRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['is_deceased', 'is_current', 'is_published', 'remove_avatar'] as $field) {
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
        $userIdRules = ['required', 'integer', 'exists:users,id'];
        if ($this->route()?->getActionMethod() === 'update') {
            $userIdRules[] = Rule::unique('monastics', 'user_id')
                ->ignore((string) $this->route('id'), 'id');
        } else {
            $userIdRules[] = Rule::unique('monastics', 'user_id');
        }

        return [
            'user_id' => $userIdRules,
            'dharma_name' => 'required|string|max:100|min:2',
            'full_name' => 'nullable|string|max:255',
            'han_nom_name' => 'nullable|string|max:150',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'gender' => 'required|string|in:male,female',
            'role_at_temple' => 'nullable|string|max:150',
            'rank_title' => 'nullable|string|max:150',
            'education_level' => 'nullable|string|max:500',
            'ordination_date' => 'nullable|date|before_or_equal:today',
            'precept_date' => 'nullable|date|before_or_equal:today|after_or_equal:ordination_date',
            'is_deceased' => 'nullable|boolean',
            'date_of_death' => 'nullable|integer|min:1|max:'.date('Y'),
            'biography' => 'nullable|string|max:65535',
            'avatar' => $this->hasFile('avatar') ? 'file|image|mimes:jpeg,png,jpg,webp|max:2048' : 'nullable|string',
            'is_current' => 'required|boolean',
            'is_published' => 'required|boolean',
            'remove_avatar' => 'nullable|boolean',
            'display_order' => 'required|integer|min:1',
            'version' => 'nullable|integer|min:1',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dharma_name.required' => trans('admin.validation.required'),
            'dharma_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'dharma_name.max' => trans('admin.validation.max100', ['max' => 100]),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'han_nom_name.max' => trans('admin.validation.max150', ['max' => 150]),
            'lineage_sect.max' => trans('admin.validation.max150', ['max' => 150]),
            'teacher_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'gender.required' => trans('admin.validation.required'),
            'gender.in' => trans('admin.validation.in'),
            'role_at_temple.max' => trans('admin.validation.max150', ['max' => 150]),
            'rank_title.max' => trans('admin.validation.max150', ['max' => 150]),
            'user_id.required' => trans('admin.validation.required'),
            'user_id.integer' => trans('admin.validation.integer'),
            'user_id.exists' => trans('admin.validation.exists'),
            'user_id.unique' => trans('admin.validation.unique'),
            'education_level.max' => trans('admin.validation.max500', ['max' => 500]),
            'ordination_date.date' => trans('admin.validation.date'),
            'ordination_date.before_or_equal' => trans('admin.validation.beforeOrEqualToday'),
            'precept_date.date' => trans('admin.validation.date'),
            'precept_date.before_or_equal' => trans('admin.validation.beforeOrEqualToday'),
            'precept_date.after_or_equal' => trans('admin.validation.preceptAfterOrdination'),
            'is_deceased.boolean' => trans('admin.validation.boolean'),
            'date_of_death.integer' => trans('admin.validation.integer'),
            'date_of_death.min' => trans('admin.validation.min1', ['min' => 1]),
            'date_of_death.max' => trans('admin.validation.maxYear', ['max' => date('Y')]),
            'biography.max' => trans('admin.validation.max65535', ['max' => 65535]),
            'avatar.image' => trans('admin.validation.image'),
            'avatar.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, png, jpg, webp']),
            'avatar.max' => trans('admin.validation.maxFileSize', ['max' => '2 MB']),
            'is_current.required' => trans('admin.validation.required'),
            'is_current.boolean' => trans('admin.validation.boolean'),
            'is_published.required' => trans('admin.validation.required'),
            'is_published.boolean' => trans('admin.validation.boolean'),
            'display_order.required' => trans('admin.validation.required'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }
}
