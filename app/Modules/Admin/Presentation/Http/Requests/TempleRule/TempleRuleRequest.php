<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRule;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;

class TempleRuleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $sanitizer = app(HtmlContentSanitizer::class);

        $sanitizedHtmlFields = [];
        foreach (['description', 'preamble', 'general_regulations', 'retreatant_rules', 'schedule_content', 'prohibited_items'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $sanitizedHtmlFields[$field] = $sanitizer->sanitize($value, 'full');
            }
        }

        $this->merge([
            ...$sanitizedHtmlFields,
            'motto' => $this->filled('motto') ? trim((string) $this->input('motto')) : null,
            'note' => $this->filled('note') ? trim((string) $this->input('note')) : null,
            'is_active' => $this->normalizeBooleanInput($this->input('is_active', true)),
            'display_order' => $this->filled('display_order') ? (int) $this->input('display_order') : 0,
        ]);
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
            'motto.required' => trans('admin.validation.required'),
            'motto.string' => trans('admin.validation.string'),
            'motto.max' => trans('admin.validation.max255', ['max' => 255]),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max65535', ['max' => 65535]),
            'preamble.required' => trans('admin.validation.required'),
            'preamble.string' => trans('admin.validation.string'),
            'general_regulations.required' => trans('admin.validation.required'),
            'general_regulations.string' => trans('admin.validation.string'),
            'retreatant_rules.string' => trans('admin.validation.string'),
            'note.string' => trans('admin.validation.string'),
            'note.max' => trans('admin.validation.max255', ['max' => 255]),
            'schedule_content.required' => trans('admin.validation.required'),
            'schedule_content.string' => trans('admin.validation.string'),
            'prohibited_items.string' => trans('admin.validation.string'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min0', ['min' => 0]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function storeRules(): array
    {
        return [
            'motto' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            'preamble' => 'required|string',
            'general_regulations' => 'required|string',
            'retreatant_rules' => 'nullable|string',
            'note' => 'nullable|string|max:255',
            'schedule_content' => 'required|string',
            'prohibited_items' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0|max:9998',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function updateRules(): array
    {
        return [
            ...$this->storeRules(),
            'version' => 'required|integer|min:1',
        ];
    }
}
