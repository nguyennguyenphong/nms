<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Faqs;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FaqRequest extends BaseFormRequest
{
    public const VALID_CATEGORIES = ['general', 'retreat', 'donation', 'refuge', 'other'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
        $question = trim((string) $this->input('question', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'question' => $question,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($question),
            'category' => mb_strtolower(trim((string) $this->input('category', 'general'))),
            'answer' => trim((string) $this->input('answer', '')),
            'display_order' => (int) $this->input('display_order', 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'question' => ['required', 'string', 'min:5', 'max:500'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('faqs', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'category' => ['required', 'string', Rule::in(self::VALID_CATEGORIES)],
            'answer' => ['required', 'string', 'min:2'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
