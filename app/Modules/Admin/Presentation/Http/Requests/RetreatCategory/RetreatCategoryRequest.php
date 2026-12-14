<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RetreatCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RetreatCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        if ($this->exists('is_active')) {
            $this->merge([
                'is_active' => $this->normalizeBooleanInput($this->input('is_active')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $categoryId = $this->isUpdateRequest() ? $this->route('id') : null;

        $rules = [
            'retreat_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('retreat_categories', 'slug')
                    ->ignore($categoryId)
                    ->whereNull('deleted_at'),
            ],
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|boolean',
            'description' => 'nullable|string|max:2000',
        ];

        if ($this->isUpdateRequest()) {
            $rules['version'] = 'nullable|integer';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'retreat_category_name.required' => trans('admin.validation.required'),
            'retreat_category_name.string' => trans('admin.validation.string'),
            'retreat_category_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'retreat_category_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),
        ];
    }

    /**
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): never
    {
        $fallback = $this->isUpdateRequest()
            ? trans('admin.invalidUpdateData')
            : trans('admin.invalidData');

        $message = $validator->errors()->first() ?: $fallback;

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with([
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }
}
