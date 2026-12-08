<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNews;

use App\Models\TempleNews;
use App\Modules\Admin\Domain\Enums\NotificationMethod;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Support\HtmlContentSanitizer;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleNewsRequest extends BaseFormRequest
{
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

        if ($this->has('video_url')) {
            $videoUrl = trim((string) $this->input('video_url'));
            $this->merge([
                'video_url' => $videoUrl !== '' ? $videoUrl : null,
            ]);
        }

        if ($this->has('published_at')) {
            $publishedAt = trim((string) $this->input('published_at'));
            $this->merge([
                'published_at' => $publishedAt !== '' ? $publishedAt : null,
            ]);
        }

        if ($this->has('content') && is_string($this->input('content'))) {
            $this->merge([
                'content' => app(HtmlContentSanitizer::class)->sanitize($this->input('content'), 'full'),
            ]);
        }

        $this->normalizeBooleanInputs(['remove_thumbnail', 'remove_banner']);

        if ($this->has('content_setting')) {
            $setting = $this->input('content_setting');
            if (is_array($setting)) {
                foreach ([
                    'is_public',
                    'is_featured',
                    'is_breaking',
                    'is_repeated',
                    'allow_comment',
                    'allow_share',
                    'allow_download',
                    'allow_print',
                ] as $field) {
                    $setting[$field] = $this->normalizeBooleanInput($setting[$field] ?? false);
                }

                if (isset($setting['meta_keywords']) && is_array($setting['meta_keywords'])) {
                    $keywords = array_filter(array_map(
                        static fn (mixed $item): string => trim((string) $item),
                        $setting['meta_keywords'],
                    ));
                    $setting['meta_keywords'] = implode(', ', $keywords);
                }

                $this->merge(['content_setting' => $setting]);
            }
        }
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
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    protected function failedValidation(Validator $validator): never
    {
        $message = $validator->errors()->first() ?: trans('admin.messages.error');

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

    /**
     * @return array<string, mixed>
     */
    private function storeRules(): array
    {
        return $this->commonRules([
            'nullable',
            'date',
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (empty($value)) {
                    return;
                }

                try {
                    if (Carbon::parse((string) $value)->lt(now()->startOfDay())) {
                        $fail(trans('admin.validation.minToday'));
                    }
                } catch (\Throwable) {
                    // Handled by date rule
                }
            },
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            ...$this->commonRules([
                'nullable',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($id): void {
                    if (empty($value)) {
                        return;
                    }

                    try {
                        $newDate = Carbon::parse((string) $value);
                    } catch (\Throwable) {
                        return;
                    }

                    $existing = $id ? TempleNews::query()->find($id) : null;
                    if ($existing && $existing->published_at !== null) {
                        $existingFormatted = $existing->published_at->format('Y-m-d H:i');
                        if ($newDate->format('Y-m-d H:i') === $existingFormatted) {
                            return;
                        }
                    }

                    if ($newDate->lt(now()->startOfDay())) {
                        $fail(trans('admin.validation.minToday'));
                    }
                },
            ]),
            'version' => 'required|integer|min:1',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function commonRules(string|array $publishedAtRule): array
    {
        return [
            'category_id' => 'required|integer|exists:temple_news_categories,id',
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:255',
            'summary' => 'required|string|max:2000',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:500',
            'author_id' => 'nullable|integer|exists:users,id',
            'priority_level' => 'nullable|integer|in:0,1,2',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'published_at' => $publishedAtRule,
            'thumbnail' => $this->mediaRule('thumbnail'),
            'banner' => $this->mediaRule('banner'),
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1|max:9998',
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.allow_print' => 'nullable|boolean',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_slug' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
            'content_setting.canonical_url' => 'nullable|url|max:255',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function storeMessages(): array
    {
        return $this->commonMessages();
    }

    /**
     * @return array<string, string>
     */
    private function updateMessages(): array
    {
        return [
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
            'version.min' => trans('admin.validation.min1', ['min' => 1]),
            ...$this->commonMessages(),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function commonMessages(): array
    {
        return [
            'category_id.required' => trans('admin.validation.required'),
            'category_id.integer' => trans('admin.validation.integer'),
            'category_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.string' => trans('admin.validation.string'),
            'title.max' => trans('admin.validation.max500', ['max' => 500]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'summary.required' => trans('admin.validation.required'),
            'summary.string' => trans('admin.validation.string'),
            'summary.max' => trans('admin.validation.max2000', ['max' => 2000]),
            'content.required' => trans('admin.validation.required'),
            'video_url.url' => trans('admin.validation.url'),
            'video_url.max' => trans('admin.validation.max500', ['max' => 500]),
            'priority_level.required' => trans('admin.validation.required'),
            'priority_level.in' => trans('admin.validation.in'),
            'status.required' => trans('admin.validation.required'),
            'status.enum' => trans('admin.validation.in'),
            'published_at.date' => trans('admin.validation.date'),
            'thumbnail.image' => trans('admin.validation.image'),
            'thumbnail.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'thumbnail.max' => trans('admin.validation.maxFileSize', ['max' => '5MB']),
            'banner.image' => trans('admin.validation.image'),
            'banner.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'banner.max' => trans('admin.validation.maxFileSize', ['max' => '5MB']),
            'content_setting.sort_order.integer' => trans('admin.validation.integer'),
            'content_setting.sort_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'content_setting.sort_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'content_setting.meta_title.max' => trans('admin.validation.max255', ['max' => 255]),
            'content_setting.meta_slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'content_setting.meta_description.max' => trans('admin.validation.max500', ['max' => 500]),
            'content_setting.meta_keywords.max' => trans('admin.validation.max255', ['max' => 255]),
            'content_setting.canonical_url.url' => trans('admin.validation.url'),
            'content_setting.canonical_url.max' => trans('admin.validation.max255', ['max' => 255]),
        ];
    }

    private function mediaRule(string $field): string
    {
        if (! $this->hasFile($field)) {
            return 'nullable|string';
        }

        return 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB;
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
