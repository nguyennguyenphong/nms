<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\DharmaVoiceCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DharmaVoiceCategoryRequest extends BaseFormRequest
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
            'dharma_category_name.required' => trans('admin.validation.required'),
            'dharma_category_name.string' => trans('admin.validation.string'),
            'dharma_category_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'dharma_category_name.max' => trans('admin.validation.max255', ['max' => 255]),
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

    private function storeRules(): array
    {
        return [
            'dharma_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_dharma_voice_categories', 'slug')->whereNull('deleted_at'),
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
            'dharma_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_dharma_voice_categories', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
            'version' => 'required|integer|min:1',
        ];
    }
}
