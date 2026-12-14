<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Retreat;

use App\Modules\Admin\Domain\Enums\RetreatStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RetreatRequest extends BaseFormRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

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

        foreach (['remove_thumbnail', 'remove_banner', 'remove_avatar'] as $field) {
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
        $retreatId = $this->isUpdateRequest() ? $this->route('id') : null;

        $rules = [
            'retreat_category_id' => 'required|integer|exists:retreat_categories,id',
            'retreat_name' => 'required|string|min:3|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('retreats', 'slug')->ignore($retreatId),
            ],
            'description' => 'nullable|string',
            'content' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'max_participants' => 'nullable|integer|min:0',
            'current_participants' => 'nullable|integer|min:0',
            'fee_amount' => 'required|numeric|min:0',
            'status' => ['required', Rule::enum(RetreatStatus::class)],
            'thumbnail' => $this->mediaRule('thumbnail'),
            'banner' => $this->mediaRule('banner'),
            'avatar' => $this->mediaRule('avatar'),
        ];

        if ($this->isUpdateRequest()) {
            $rules['remove_thumbnail'] = 'nullable|boolean';
            $rules['remove_banner'] = 'nullable|boolean';
            $rules['remove_avatar'] = 'nullable|boolean';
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
            'retreat_category_id.required' => trans('admin.validation.required'),
            'retreat_category_id.exists' => trans('admin.validation.exists'),
            'retreat_name.required' => trans('admin.validation.required'),
            'retreat_name.min' => trans('admin.validation.min3', ['min' => 3]),
            'retreat_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'content.required' => trans('admin.validation.required'),
            'start_time.required' => trans('admin.validation.required'),
            'end_time.required' => trans('admin.validation.required'),
            'end_time.after_or_equal' => trans('admin.validation.afterOrEqual'),
            'fee_amount.required' => trans('admin.validation.required'),
            'status.required' => trans('admin.validation.required'),
            'thumbnail.image' => trans('admin.validation.image'),
            'thumbnail.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'thumbnail.max' => trans('admin.validation.max5120', ['max' => 5120]),
            'banner.image' => trans('admin.validation.image'),
            'banner.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'banner.max' => trans('admin.validation.max5120', ['max' => 5120]),
            'avatar.image' => trans('admin.validation.image'),
            'avatar.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'avatar.max' => trans('admin.validation.max5120', ['max' => 5120]),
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

    private function mediaRule(string $field): string
    {
        if (! $this->hasFile($field)) {
            return 'nullable';
        }

        return 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB;
    }
}
