<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleScripture;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleScriptureRequest extends BaseFormRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        if ($this->has('content') && is_string($this->input('content'))) {
            $this->merge([
                'content' => app(HtmlContentSanitizer::class)->sanitize($this->input('content'), 'full'),
            ]);
        }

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
            'title' => 'required|string|min:5|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'author' => 'nullable|string|max:255',
            'translator' => 'nullable|string|max:255',
            'summary' => 'required|string|min:5',
            'content' => 'nullable|string',
            'pdf_url' => $this->hasFile('pdf_url') ? 'file|mimes:pdf|max:51200' : 'nullable|string|max:255',
            'pdf_file_size' => 'nullable|integer|min:0',
            'epub_url' => $this->hasFile('epub_url') ? 'file|mimes:epub,zip|max:51200' : 'nullable|string|max:255',
            'cover_image' => $this->hasFile('cover_image')
                ? 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB
                : 'nullable|string|max:255',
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
            'title.min' => trans('admin.validation.min5', ['min' => 5]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'author.max' => trans('admin.validation.max255', ['max' => 255]),
            'translator.max' => trans('admin.validation.max255', ['max' => 255]),
            'summary.required' => trans('admin.validation.required'),
            'summary.min' => trans('admin.validation.min5', ['min' => 5]),
            'pdf_url.mimes' => trans('admin.validation.mimes', ['mimes' => 'pdf']),
            'pdf_url.max' => trans('admin.validation.max51200', ['max' => 51200]),
            'epub_url.mimes' => trans('admin.validation.mimes', ['mimes' => 'epub, zip']),
            'epub_url.max' => trans('admin.validation.max51200', ['max' => 51200]),
            'cover_image.image' => trans('admin.validation.image'),
            'cover_image.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'cover_image.max' => trans('admin.validation.max5120', ['max' => 5120]),
            'is_featured.required' => trans('admin.validation.required'),
            'is_featured.boolean' => trans('admin.validation.boolean'),
            'is_public.required' => trans('admin.validation.required'),
            'is_public.boolean' => trans('admin.validation.boolean'),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }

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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
