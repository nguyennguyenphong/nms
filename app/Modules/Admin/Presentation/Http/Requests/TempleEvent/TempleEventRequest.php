<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleEvent;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleEventRequest extends BaseFormRequest
{
    private const BOOLEAN_SETTING_FIELDS = [
        'is_public',
        'is_featured',
        'is_breaking',
        'is_repeated',
        'allow_comment',
        'allow_share',
        'allow_download',
        'allow_print',
    ];

    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    public function authorize(): bool
    {
        return true;
    }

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

        if ($this->has('requires_approval')) {
            $this->merge([
                'requires_approval' => $this->normalizeBooleanInput($this->input('requires_approval', false)),
            ]);
        }

        if ($this->has('requires_registration')) {
            $this->merge([
                'requires_registration' => $this->normalizeBooleanInput($this->input('requires_registration', false)),
            ]);
        }

        $this->prepareContentSetting();

        if ($this->isUpdateRequest()) {
            $this->merge([
                'remove_thumbnail' => $this->normalizeBooleanInput($this->input('remove_thumbnail', false)),
                'remove_banner' => $this->normalizeBooleanInput($this->input('remove_banner', false)),
            ]);

            if ($this->header('X-Inertia') && ! $this->has('tags')) {
                $this->merge(['tags' => []]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(TempleInfoService $templeInfoService): array
    {
        $contactRule = $templeInfoService->hasContactInformation() ? 'nullable' : 'required';
        $eventId = $this->isUpdateRequest() ? $this->route('id') : null;

        $rules = [
            'event_category_id' => [
                'required',
                'integer',
                Rule::exists('temple_event_categories', 'id')->whereNull('deleted_at'),
            ],
            'title' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_events', 'slug')->ignore($eventId),
            ],
            'description' => 'required|string',
            'content' => 'required|string',
            'event_type' => ['required', Rule::enum(EventType::class)],
            'status' => ['required', Rule::enum(EventStatus::class)],
            'location' => 'nullable|string|max:255',
            'map_latitude' => 'nullable|numeric|between:-90,90',
            'map_longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'requires_approval' => 'nullable|boolean',
            'requires_registration' => 'nullable|boolean',
            'max_participants' => 'nullable|integer|min:0',
            'contact_person' => "{$contactRule}|string|max:50",
            'contact_phone' => "{$contactRule}|string|max:20",
            'contact_email' => "{$contactRule}|email|max:50",
            'thumbnail' => $this->mediaRule('thumbnail'),
            'banner' => $this->mediaRule('banner'),
            'tags' => 'nullable|array',
            'tags.*' => 'required|string|max:100',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1',
            'content_setting.notification_method' => 'nullable|string|max:30|in:none,email,sms',
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.allow_print' => 'nullable|boolean',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_slug' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:255',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
            'content_setting.canonical_url' => 'nullable|string|max:255',
        ];

        if ($this->isUpdateRequest()) {
            $rules['remove_thumbnail'] = 'nullable|boolean';
            $rules['remove_banner'] = 'nullable|boolean';
            $rules['version'] = 'required|integer';
        } else {
            $rules['content_setting.slug'] = 'nullable|string|max:191';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [
            'event_category_id.required' => trans('admin.validation.required'),
            'event_category_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.min' => trans('admin.validation.min5', ['min' => 5]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'description.required' => trans('admin.validation.required'),
            'content.required' => trans('admin.validation.required'),
            'event_type.required' => trans('admin.validation.required'),
            'status.required' => trans('admin.validation.required'),
            'end_date.after_or_equal' => trans('admin.validation.afterOrEqual'),
            'contact_person.required' => trans('admin.validation.required'),
            'contact_person.max' => trans('admin.validation.max50', ['max' => 50]),
            'contact_phone.required' => trans('admin.validation.required'),
            'contact_phone.max' => trans('admin.validation.max20', ['max' => 20]),
            'contact_email.required' => trans('admin.validation.required'),
            'contact_email.email' => trans('admin.validation.email'),
            'contact_email.max' => trans('admin.validation.max50', ['max' => 50]),
            'thumbnail.image' => trans('admin.validation.image'),
            'thumbnail.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'thumbnail.max' => trans('admin.validation.max5120', ['max' => 5120]),
            'banner.image' => trans('admin.validation.image'),
            'banner.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'banner.max' => trans('admin.validation.max5120', ['max' => 5120]),
        ];

        if (! $this->isUpdateRequest()) {
            $messages['content_setting.required'] = trans('admin.validation.required');
            $messages['content_setting.sort_order.required'] = trans('admin.validation.required');
            $messages['content_setting.sort_order.min'] = trans('admin.validation.min1', ['min' => 1]);
            $messages['content_setting.slug.required'] = trans('admin.validation.required');
            $messages['content_setting.slug.unique'] = trans('admin.validation.unique');
        }

        return $messages;
    }

    /**
     * @throws HttpResponseException
     */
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

    private function prepareContentSetting(): void
    {
        $flatSettingKeys = [
            ...self::BOOLEAN_SETTING_FIELDS,
            'allow_print',
            'meta_title',
            'meta_slug',
            'meta_description',
            'meta_keywords',
            'canonical_url',
        ];

        $setting = $this->input('content_setting');
        if (! is_array($setting)) {
            $hasFlatSetting = false;
            foreach ($flatSettingKeys as $key) {
                if ($this->has($key)) {
                    $hasFlatSetting = true;
                    break;
                }
            }

            if (! $hasFlatSetting) {
                return;
            }

            $setting = [];
            foreach ($flatSettingKeys as $key) {
                if ($this->has($key)) {
                    $setting[$key] = $this->input($key);
                }
            }
        }

        if (isset($setting['meta_keywords']) && is_array($setting['meta_keywords'])) {
            $keywords = array_filter(array_map(
                static fn (mixed $item): string => trim((string) $item),
                $setting['meta_keywords'],
            ));
            $setting['meta_keywords'] = implode(', ', $keywords);
        }

        if (! $this->isUpdateRequest() && empty($setting['slug'])) {
            $baseForSlug = $this->input('slug') ?: ($setting['meta_title'] ?? $this->input('title') ?? 'event');
            $setting['slug'] = Str::slug((string) $baseForSlug).'-settings';
        }

        foreach ([...self::BOOLEAN_SETTING_FIELDS, 'allow_print'] as $field) {
            $setting[$field] = $this->normalizeBooleanInput($setting[$field] ?? false);
        }

        $this->merge(['content_setting' => $setting]);
    }

    private function mediaRule(string $field): string
    {
        if (! $this->hasFile($field)) {
            return 'nullable';
        }

        return 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB;
    }
}
