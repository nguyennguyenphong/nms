<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleScriptureCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TempleScriptureCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isUpdate = $this->isUpdateRequest();
        $id = $this->route('id');

        $slugRule = Rule::unique('temple_scripture_categories', 'slug')->whereNull('deleted_at');
        $parentRule = Rule::exists('temple_scripture_categories', 'id')->whereNull('deleted_at');

        if ($isUpdate) {
            $slugRule->ignore($id);
        }

        $rules = [
            'scripture_category_name' => 'required|string|min:2|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'parent_id' => ['nullable', 'integer', $parentRule],
            'description' => 'nullable|string|max:2000',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|boolean',
        ];

        if ($isUpdate) {
            $rules['version'] = 'required|integer|min:1';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scripture_category_name.required' => trans('admin.validation.required'),
            'scripture_category_name.string' => trans('admin.validation.string'),
            'scripture_category_name.min' => trans('admin.validation.min5', ['min' => 2]),
            'scripture_category_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'parent_id.exists' => trans('admin.validation.exists'),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $message = $validator->errors()->first() ?: trans('admin.messages.error');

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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
