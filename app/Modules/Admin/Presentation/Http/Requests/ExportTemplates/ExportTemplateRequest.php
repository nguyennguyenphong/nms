<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\ExportTemplates;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExportTemplateRequest extends BaseFormRequest
{
    public const VALID_TYPES = ['certificate', 'receipt', 'report', 'card', 'other'];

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
        $slug = $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($name);

        $rawVariables = $this->input('variables', '[]');
        $variables = is_array($rawVariables)
            ? $rawVariables
            : (json_decode((string) $rawVariables, true) ?? []);

        $this->merge([
            'name' => $name,
            'slug' => $slug,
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
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => [
                'required',
                'string',
                'min:2',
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
}
