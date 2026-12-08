<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TempleNewsCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
            'news_category_name.required' => trans('admin.validation.required'),
            'news_category_name.string' => trans('admin.validation.string'),
            'news_category_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'news_category_name.max' => trans('admin.validation.max255', ['max' => 255]),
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
        return $this->commonRules(
            Rule::unique('temple_news_categories', 'slug')->whereNull('deleted_at')
        );
    }

    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            ...$this->commonRules(
                Rule::unique('temple_news_categories', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ),
            'version' => 'required|integer|min:1',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function commonRules(mixed $slugUniqueRule): array
    {
        return [
            'news_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                $slugUniqueRule,
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
