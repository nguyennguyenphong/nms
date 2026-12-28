<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Faqs;

use App\Modules\Admin\Domain\Enums\FaqCategory;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FaqRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs([
            'is_active',
            'is_featured',
            'show_on_website',
            'send_email_on_answer',
        ]);

        $question = trim(strip_tags((string) $this->input('question', '')));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'question' => $question,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($question),
            'category' => mb_strtolower(trim((string) $this->input('category', FaqCategory::General->value))),
            'answer' => $this->filled('answer') ? trim((string) $this->input('answer')) : null,
            'asker_name' => $this->filled('asker_name') ? trim(strip_tags((string) $this->input('asker_name'))) : null,
            'asker_email' => $this->filled('asker_email') ? mb_strtolower(trim((string) $this->input('asker_email'))) : null,
            'display_order' => (int) $this->input('display_order', 1),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $showOnWebsite = $this->boolean('show_on_website');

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
            'category' => ['required', 'string', Rule::enum(FaqCategory::class)],
            'answer' => $showOnWebsite ? ['required', 'string', 'min:2'] : ['nullable', 'string'],
            'asker_name' => ['required', 'string', 'min:2', 'max:150'],
            'asker_email' => ['required', 'email', 'max:150'],
            'is_featured' => ['required', 'boolean'],
            'show_on_website' => ['required', 'boolean'],
            'send_email_on_answer' => ['required', 'boolean'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
