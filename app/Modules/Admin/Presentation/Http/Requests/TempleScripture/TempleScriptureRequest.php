<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleScripture;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TempleScriptureRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs([
            'is_featured',
            'is_public',
            'is_downloaded',
            'remove_pdf_url',
            'remove_epub_url',
            'remove_cover_image',
        ]);
    }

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

        $slugRule = Rule::unique('temple_scriptures', 'slug')->whereNull('deleted_at');
        if ($isUpdate) {
            $slugRule->ignore($id);
        }

        $categoryRule = Rule::exists('temple_scripture_categories', 'id')->whereNull('deleted_at');

        $rules = [
            'category_id' => ['required', 'integer', $categoryRule],
            'title' => 'required|string|min:2|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'author' => 'nullable|string|max:255',
            'translator' => 'nullable|string|max:255',
            'summary' => 'required|string',
            'content' => 'nullable|string',
            'pdf_url' => $this->hasFile('pdf_url') ? 'file|mimes:pdf|max:51200' : 'nullable|string|max:255',
            'pdf_file_size' => 'nullable|integer|min:0',
            'epub_url' => $this->hasFile('epub_url') ? 'file|mimes:epub,zip|max:51200' : 'nullable|string|max:255',
            'cover_image' => $this->hasFile('cover_image') ? 'file|image|mimes:jpeg,jpg,png,webp|max:5120' : 'nullable|string|max:255',
            'download_count' => 'nullable|integer|min:0',
            'view_count' => 'nullable|integer|min:0',
            'is_featured' => 'required|boolean',
            'is_public' => 'required|boolean',
            'is_downloaded' => 'nullable|boolean',
            'remove_pdf_url' => 'nullable|boolean',
            'remove_epub_url' => 'nullable|boolean',
            'remove_cover_image' => 'nullable|boolean',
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
            'category_id.required' => trans('admin.validation.required'),
            'category_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.min' => trans('admin.validation.min5', ['min' => 2]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'author.max' => trans('admin.validation.max255', ['max' => 255]),
            'translator.max' => trans('admin.validation.max255', ['max' => 255]),
            'summary.required' => trans('admin.validation.required'),
            'pdf_url.mimes' => trans('admin.validation.mimes'),
            'pdf_url.max' => trans('admin.validation.max51200'),
            'epub_url.mimes' => trans('admin.validation.mimes'),
            'epub_url.max' => trans('admin.validation.max51200'),
            'cover_image.image' => trans('admin.validation.image'),
            'cover_image.mimes' => trans('admin.validation.mimes'),
            'cover_image.max' => trans('admin.validation.max5120'),
            'is_featured.required' => trans('admin.validation.required'),
            'is_featured.boolean' => trans('admin.validation.boolean'),
            'is_public.required' => trans('admin.validation.required'),
            'is_public.boolean' => trans('admin.validation.boolean'),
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
