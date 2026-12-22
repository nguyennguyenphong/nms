<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\ExportTemplates;

use App\Models\ExportTemplate;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ExportTemplateRequest extends BaseFormRequest
{
    public const VALID_TYPES = ['email', 'certificate', 'receipt', 'report', 'card', 'other'];

    public const VALID_ORIENTATIONS = ['portrait', 'landscape'];

    public const VALID_PAPER_SIZES = ['A4', 'A5', 'Letter'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
        $name = trim((string) $this->input('name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $rawVariables = $this->input('variables', '[]');
        $variables = is_array($rawVariables)
            ? $rawVariables
            : (json_decode((string) $rawVariables, true) ?? []);

        $this->merge([
            'model_id' => $this->filled('model_id') ? (int) $this->input('model_id') : null,
            'model_type' => trim((string) $this->input('model_type', '')),
            'name' => $name,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null,
            'type' => mb_strtolower(trim((string) $this->input('type', 'other'))),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'html_content' => (string) $this->input('html_content', ''),
            'css_content' => $this->filled('css_content') ? (string) $this->input('css_content') : null,
            'variables' => is_array($variables) ? array_values($variables) : [],
            'orientation' => mb_strtolower(trim((string) $this->input('orientation', 'portrait'))),
            'paper_size' => trim((string) $this->input('paper_size', 'A4')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'model_id' => ['nullable', 'integer', 'exists:models,id'],
            'model_type' => ['required', 'string', 'max:255', 'regex:/^App\\\\Models\\\\[A-Za-z0-9_]+$/'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('export_templates', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'type' => ['required', 'string', Rule::in(self::VALID_TYPES)],
            'description' => ['nullable', 'string', 'max:1000'],
            'html_content' => ['required', 'string'],
            'css_content' => ['nullable', 'string'],
            'variables' => ['present', 'array'],
            'orientation' => ['required', 'string', Rule::in(self::VALID_ORIENTATIONS)],
            'paper_size' => ['required', 'string', Rule::in(self::VALID_PAPER_SIZES)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateModelType($validator);
            $this->validateSafeHtml($validator);
            $this->validateUniqueName($validator);
            $this->validateTrashedSlugConflict($validator);
        });
    }

    private function validateModelType(Validator $validator): void
    {
        $modelType = trim((string) $this->input('model_type', ''));
        if ($modelType !== '' && ! class_exists($modelType)) {
            $validator->errors()->add('model_type', trans('admin.exportTemplates.invalidModelType'));
        }
    }

    private function validateSafeHtml(Validator $validator): void
    {
        $html = (string) $this->input('html_content', '');
        $css = (string) ($this->input('css_content') ?? '');

        if (preg_match(ExportTemplateRenderService::UNSAFE_DIRECTIVE_PATTERN, $html) === 1) {
            $validator->errors()->add('html_content', trans('admin.exportTemplates.unsafeHtmlDirective'));
        }

        if (preg_match(ExportTemplateRenderService::UNSAFE_DIRECTIVE_PATTERN, $css) === 1) {
            $validator->errors()->add('css_content', trans('admin.exportTemplates.unsafeHtmlDirective'));
        }
    }

    private function validateUniqueName(Validator $validator): void
    {
        $name = trim((string) $this->input('name', ''));
        if ($name === '') {
            return;
        }

        $id = $this->route('id');
        $query = ExportTemplate::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)]);

        if ($id !== null) {
            $query->where('id', '!=', (int) $id);
        }

        if ($query->exists()) {
            $validator->errors()->add('name', trans('admin.validation.unique'));
        }
    }

    private function validateTrashedSlugConflict(Validator $validator): void
    {
        $id = $this->route('id');
        $slug = trim((string) ($this->input('slug') ?? ''));

        if ($id === null || $slug === '') {
            return;
        }

        $trashedConflict = ExportTemplate::withTrashed()
            ->where('slug', $slug)
            ->where('id', '!=', (int) $id)
            ->whereNotNull('deleted_at')
            ->exists();

        if ($trashedConflict) {
            $validator->errors()->add('slug', trans('admin.validation.unique'));
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'model_id.integer' => trans('admin.validation.integer'),
            'model_id.exists' => trans('admin.validation.exists'),
            'model_type.required' => trans('admin.validation.required'),
            'model_type.string' => trans('admin.validation.string'),
            'model_type.max' => trans('admin.validation.max255', ['max' => 255]),
            'model_type.regex' => trans('admin.exportTemplates.invalidModelType'),
            'name.required' => trans('admin.validation.required'),
            'name.string' => trans('admin.validation.string'),
            'name.min' => trans('admin.validation.min2', ['min' => 2]),
            'name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.regex' => trans('admin.exportTemplates.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
            'type.required' => trans('admin.validation.required'),
            'type.in' => trans('admin.validation.in'),
            'description.max' => trans('admin.validation.max1000', ['max' => 1000]),
            'html_content.required' => trans('admin.validation.required'),
            'variables.present' => trans('admin.validation.required'),
            'variables.array' => trans('admin.validation.array'),
            'orientation.required' => trans('admin.validation.required'),
            'orientation.in' => trans('admin.validation.in'),
            'paper_size.required' => trans('admin.validation.required'),
            'paper_size.in' => trans('admin.validation.in'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
