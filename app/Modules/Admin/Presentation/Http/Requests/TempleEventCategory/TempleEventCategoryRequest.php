<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleEventCategory;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TempleEventCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'event_category_name' => $this->event_category_name,
            'slug' => $this->slug,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'description' => $this->description,
            'version' => $this->version,
        ]);
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'event_category_name.required' => trans('admin.validation.required'),
            'event_category_name.string' => trans('admin.validation.string'),
            'event_category_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'event_category_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->isUpdateRequest()) {
            $this->updateFailedValidation($validator);

            return;
        }

        $this->storeFailedValidation($validator);
    }

    private function storeRules(): array
    {
        return [
            'event_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_event_categories', 'slug')->whereNull('deleted_at'),
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
        ];
    }

    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            'event_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_event_categories', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeFailedValidation(Validator $validator): never
    {
        $this->throwValidationRedirect($validator, trans('admin.messages.error'));
    }

    private function updateFailedValidation(Validator $validator): never
    {
        $this->throwValidationRedirect($validator, trans('admin.messages.error'));
    }

    private function throwValidationRedirect(Validator $validator, string $fallbackMessage): never
    {
        $message = $validator->errors()->first() ?: $fallbackMessage;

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
