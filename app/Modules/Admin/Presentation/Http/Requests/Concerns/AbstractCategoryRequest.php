<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Concerns;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Shared validation rules, messages, and Inertia error formatting for admin categories.
 */
abstract class AbstractCategoryRequest extends BaseFormRequest
{
    abstract protected function nameField(): string;

    abstract protected function tableName(): string;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $nameField = $this->nameField();

        if ($this->has($nameField) && is_string($this->input($nameField))) {
            $this->merge([
                $nameField => trim($this->input($nameField)),
            ]);
        }

        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $nameField = $this->nameField();
        $slugRule = Rule::unique($this->tableName(), 'slug')->whereNull('deleted_at');

        if ($this->isUpdateRequest()) {
            $slugRule->ignore($this->route('id'));
        }

        $rules = [
            $nameField => 'required|string|min:5|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
        ];

        if ($this->isUpdateRequest()) {
            $rules['version'] = 'required|integer|min:1';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $nameField = $this->nameField();

        return [
            "{$nameField}.required" => trans('admin.validation.required'),
            "{$nameField}.string" => trans('admin.validation.string'),
            "{$nameField}.min" => trans('admin.validation.min5', ['min' => 5]),
            "{$nameField}.max" => trans('admin.validation.max255', ['max' => 255]),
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

    protected function failedValidation(Validator $validator): never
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

    protected function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
