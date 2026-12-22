<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleWebAnnouncements;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleWebAnnouncementRequest extends BaseFormRequest
{
    public const VALID_TYPES = ['general', 'system', 'event', 'ceremony', 'maintenance', 'urgent'];

    public const VALID_CHANNELS = ['all', 'web_banner', 'inbox', 'mobile_push'];

    public const VALID_AUDIENCES = ['all', 'admins', 'members', 'roles', 'users'];

    public const VALID_PRIORITIES = ['low', 'normal', 'high', 'urgent'];

    public const VALID_STATUSES = ['draft', 'published', 'archived'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_pinned', 'auto_dispatch']);
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'title' => $title,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title),
            'summary' => $this->filled('summary') ? trim((string) $this->input('summary')) : null,
            'content' => trim((string) $this->input('content', '')),
            'announcement_type' => mb_strtolower(trim((string) $this->input('announcement_type', 'general'))),
            'display_channel' => mb_strtolower(trim((string) $this->input('display_channel', 'all'))),
            'audience_type' => mb_strtolower(trim((string) $this->input('audience_type', 'all'))),
            'target_role_ids' => $this->normalizeIdList($this->input('target_role_ids')),
            'target_user_ids' => $this->normalizeIdList($this->input('target_user_ids')),
            'action_url' => $this->filled('action_url') ? trim((string) $this->input('action_url')) : null,
            'deep_link' => $this->filled('deep_link') ? trim((string) $this->input('deep_link')) : null,
            'payload' => $this->normalizeJsonPayload($this->input('payload')),
            'priority' => mb_strtolower(trim((string) $this->input('priority', 'normal'))),
            'status' => mb_strtolower(trim((string) $this->input('status', 'draft'))),
            'is_pinned' => $this->boolean('is_pinned'),
            'auto_dispatch' => $this->has('auto_dispatch') ? $this->boolean('auto_dispatch') : true,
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
            'title' => ['required', 'string', 'min:5', 'max:500'],
            'slug' => [
                'nullable',
                'string',
                'min:2',
                'max:500',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_web_announcements', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'summary' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'announcement_type' => ['required', 'string', Rule::in(self::VALID_TYPES)],
            'display_channel' => ['required', 'string', Rule::in(self::VALID_CHANNELS)],
            'audience_type' => ['required', 'string', Rule::in(self::VALID_AUDIENCES)],
            'target_role_ids' => ['nullable', 'array', 'required_if:audience_type,roles'],
            'target_role_ids.*' => ['integer', 'exists:role,id'],
            'target_user_ids' => ['nullable', 'array', 'required_if:audience_type,users'],
            'target_user_ids.*' => ['integer', 'exists:users,id'],
            'action_url' => ['nullable', 'string', 'max:500', 'regex:/^(\/(?!\/)|https?:\/\/).+/i'],
            'deep_link' => ['nullable', 'string', 'max:500'],
            'payload' => ['nullable', 'array'],
            'priority' => ['required', 'string', Rule::in(self::VALID_PRIORITIES)],
            'is_pinned' => ['required', 'boolean'],
            'auto_dispatch' => ['required', 'boolean'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
            'publish_start' => ['nullable', 'date', 'after_or_equal:today'],
            'publish_end' => [
                'nullable',
                'date',
                'after_or_equal:today',
                Rule::when($this->filled('publish_start'), ['after:publish_start']),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => trans('admin.templeWebAnnouncements.titleRequired'),
            'title.min' => trans('admin.templeWebAnnouncements.titleMin'),
            'slug.regex' => trans('admin.templeWebAnnouncements.slugFormat'),
            'slug.unique' => trans('admin.templeWebAnnouncements.slugUnique'),
            'content.required' => trans('admin.templeWebAnnouncements.contentRequired'),
            'target_role_ids.required_if' => trans('admin.templeWebAnnouncements.targetRolesRequired'),
            'target_user_ids.required_if' => trans('admin.templeWebAnnouncements.targetUsersRequired'),
            'publish_start.after_or_equal' => trans('admin.templeWebAnnouncements.publishStartNotInPast'),
            'publish_end.after_or_equal' => trans('admin.templeWebAnnouncements.publishEndNotInPast'),
            'publish_end.after' => trans('admin.templeWebAnnouncements.publishEndAfterStart'),
        ];
    }

    /**
     * @return list<int>|null
     */
    private function normalizeIdList(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $value), static fn (int $v): bool => $v > 0)));

        return $ids !== [] ? $ids : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function normalizeJsonPayload(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
}
