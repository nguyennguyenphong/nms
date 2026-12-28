<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleHeroes;

use App\Models\TempleHero;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleHeroRequest extends BaseFormRequest
{
    public const VALID_SOURCE_TYPES = [
        'manual',
        'latest_news',
        'upcoming_event',
        'featured_retreat',
        'latest_dharma_voice',
        'featured_scripture',
        'featured_gallery',
        'latest_announcement',
        'monastic_list',
        'charity_activity',
    ];

    private const HEX_COLOR_REGEX = '/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/';

    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active', 'remove_background_image']);
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $rawItems = $this->input('items', []);
        $decodedItems = is_array($rawItems) ? $rawItems : (json_decode((string) $rawItems, true) ?? []);

        $normalizedItems = [];
        if (is_array($decodedItems)) {
            foreach ($decodedItems as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $itemTitle = trim((string) ($item['title'] ?? ''));
                $itemSubtitle = trim((string) ($item['subtitle'] ?? ''));
                $itemImage = trim((string) ($item['image'] ?? ''));
                $itemLink = trim((string) ($item['link'] ?? ''));

                if ($itemTitle === '' && $itemSubtitle === '' && $itemImage === '' && $itemLink === '') {
                    continue;
                }

                $normalizedItems[] = [
                    'title' => $itemTitle,
                    'subtitle' => $itemSubtitle,
                    'image' => $itemImage,
                    'link' => $itemLink,
                ];
            }
        }

        $heroMode = mb_strtolower(trim((string) $this->input('hero_mode', 'image_text')));
        $heroModeIndex = array_search($heroMode, TempleHero::HERO_MODES, true);
        $resolvedDisplayType = $heroModeIndex !== false
            ? $heroModeIndex + 1
            : (int) $this->input('display_type', 1);

        $merged = [
            'title' => $title,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title),
            'menu_id' => $this->filled('menu_id') ? (int) $this->input('menu_id') : null,
            'display_type' => $resolvedDisplayType,
            'hero_mode' => $heroMode,
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'background_color' => $this->filled('background_color') ? trim((string) $this->input('background_color')) : '#7c2d12',
            'text_color' => $this->filled('text_color') ? trim((string) $this->input('text_color')) : '#ffffff',
            'cta_text' => $this->filled('cta_text') ? trim((string) $this->input('cta_text')) : null,
            'cta_link' => $this->filled('cta_link') ? trim((string) $this->input('cta_link')) : null,
            'overlay_opacity' => (int) $this->input('overlay_opacity', 40),
            'marquee_speed' => (int) $this->input('marquee_speed', 30),
            'autoplay_interval' => (int) $this->input('autoplay_interval', 5000),
            'display_order' => (int) $this->input('display_order', 0),
            'items' => $normalizedItems,
            'source_type' => mb_strtolower(trim((string) $this->input('source_type', 'manual'))),
            'source_limit' => (int) $this->input('source_limit', 5),
        ];

        if (! $this->hasFile('background_image')) {
            $merged['background_image'] = $this->filled('background_image')
                ? trim((string) $this->input('background_image'))
                : null;
        }

        $this->merge($merged);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $safeUrlRule = $this->safeUrlOrPathRule();

        return [
            'title' => ['required', 'string', 'min:2', 'max:200'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_heroes', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'menu_id' => [
                'nullable',
                'integer',
                Rule::exists('temple_menus', 'id')->where('guard_name', 'web')->whereNull('deleted_at'),
            ],
            'display_type' => ['required', 'integer', 'between:1,6'],
            'hero_mode' => ['required', 'string', Rule::in(TempleHero::HERO_MODES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'background_image' => $this->hasFile('background_image')
                ? ['nullable', 'file', 'image', 'mimes:'.self::IMAGE_MIMES, 'max:'.self::MAX_IMAGE_KB]
                : ['nullable', 'string', 'max:255', $safeUrlRule],
            'remove_background_image' => ['nullable', 'boolean'],
            'background_color' => ['nullable', 'string', 'max:30', 'regex:'.self::HEX_COLOR_REGEX],
            'text_color' => ['nullable', 'string', 'max:30', 'regex:'.self::HEX_COLOR_REGEX],
            'cta_text' => ['nullable', 'string', 'max:100'],
            'cta_link' => ['nullable', 'string', 'max:500', $safeUrlRule],
            'overlay_opacity' => ['required', 'integer', 'between:0,95'],
            'marquee_speed' => ['required', 'integer', 'between:5,120'],
            'autoplay_interval' => ['required', 'integer', 'between:1500,20000'],
            'display_order' => ['required', 'integer', 'between:0,9999'],
            'items' => ['nullable', 'array', 'max:20'],
            'items.*.title' => ['nullable', 'string', 'max:255'],
            'items.*.subtitle' => ['nullable', 'string', 'max:500'],
            'items.*.image' => ['nullable', 'string', 'max:500', $safeUrlRule],
            'items.*.link' => ['nullable', 'string', 'max:500', $safeUrlRule],
            'source_type' => ['required', 'string', Rule::in(self::VALID_SOURCE_TYPES)],
            'source_limit' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function safeUrlOrPathRule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            if (! is_string($value)) {
                $fail(trans('admin.validation.string', ['attribute' => $attribute]));

                return;
            }

            $trimmed = trim($value);
            if ($trimmed === '') {
                return;
            }

            if (str_contains($trimmed, '..')) {
                $fail('Đường dẫn không hợp lệ.');

                return;
            }

            if (str_starts_with($trimmed, 'storage/')) {
                return;
            }

            if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
                return;
            }

            $scheme = parse_url($trimmed, PHP_URL_SCHEME);
            if (is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true) && filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
                return;
            }

            $fail('Liên kết hoặc đường dẫn ảnh phải là đường dẫn nội bộ (/...) hoặc URL http(s) hợp lệ.');
        };
    }
}
