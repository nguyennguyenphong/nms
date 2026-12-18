<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleWebAnnouncements;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleWebAnnouncementRequest extends BaseFormRequest
{
    public const VALID_PRIORITIES = ['low', 'normal', 'high', 'urgent'];

    public const VALID_STATUSES = ['draft', 'published', 'archived'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_pinned']);
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'title' => $title,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title),
            'summary' => $this->filled('summary') ? trim((string) $this->input('summary')) : null,
            'content' => trim((string) $this->input('content', '')),
            'priority' => mb_strtolower(trim((string) $this->input('priority', 'normal'))),
            'status' => mb_strtolower(trim((string) $this->input('status', 'draft'))),
            'publish_start' => $this->filled('publish_start') ? (string) $this->input('publish_start') : null,
            'publish_end' => $this->filled('publish_end') ? (string) $this->input('publish_end') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => ['required', 'string', 'min:2', 'max:500'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:500',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_web_announcements', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'summary' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'string', Rule::in(self::VALID_PRIORITIES)],
            'is_pinned' => ['required', 'boolean'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
            'publish_start' => ['nullable', 'date'],
            'publish_end' => ['nullable', 'date', 'after_or_equal:publish_start'],
        ];
    }
}
