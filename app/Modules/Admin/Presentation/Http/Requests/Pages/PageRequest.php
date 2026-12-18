<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Pages;

use App\Models\Page;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active', 'is_system']);

        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $slug = $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title);

        $id = $this->route('id');
        $existing = $id !== null ? Page::query()->whereKey($id)->first() : null;

        // System pages keep their canonical slug and system flag intact
        if ($existing !== null && (bool) $existing->is_system) {
            $slug = (string) $existing->slug;
        }

        $this->merge([
            'title' => $title,
            'slug' => $slug,
            'version' => $this->filled('version') ? trim((string) $this->input('version')) : null,
            'content' => trim((string) $this->input('content', '')),
            'meta_title' => $this->filled('meta_title') ? trim((string) $this->input('meta_title')) : null,
            'meta_description' => $this->filled('meta_description') ? trim((string) $this->input('meta_description')) : null,
            'is_system' => $existing !== null && (bool) $existing->is_system
                ? true
                : $this->boolean('is_system', false),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('pages', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'version' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
            'is_system' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => trans('admin.validation.required'),
            'title.string' => trans('admin.validation.string'),
            'title.min' => trans('admin.validation.min', ['min' => 2]),
            'title.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.required' => trans('admin.validation.required'),
            'slug.string' => trans('admin.validation.string'),
            'slug.min' => trans('admin.validation.min', ['min' => 2]),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.regex' => trans('admin.pages.validation.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
            'version.max' => trans('admin.validation.max100', ['max' => 100]),
            'content.required' => trans('admin.validation.required'),
            'content.string' => trans('admin.validation.string'),
            'meta_title.max' => trans('admin.validation.max255', ['max' => 255]),
            'meta_description.max' => trans('admin.validation.max500', ['max' => 500]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'is_system.required' => trans('admin.validation.required'),
            'is_system.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
