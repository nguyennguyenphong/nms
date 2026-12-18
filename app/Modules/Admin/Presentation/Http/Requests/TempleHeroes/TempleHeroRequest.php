<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleHeroes;

use App\Models\TempleHero;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleHeroRequest extends BaseFormRequest
{
    public const VALID_SOURCE_TYPES = ['manual', 'latest_news', 'upcoming_event', 'featured_retreat'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
        $title = trim((string) $this->input('title', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $rawItems = $this->input('items', []);
        $items = is_array($rawItems) ? $rawItems : (json_decode((string) $rawItems, true) ?? []);

        $this->merge([
            'title' => $title,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($title),
            'menu_id' => $this->filled('menu_id') ? (int) $this->input('menu_id') : null,
            'display_type' => (int) $this->input('display_type', 1),
            'hero_mode' => mb_strtolower(trim((string) $this->input('hero_mode', 'image_text'))),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'background_image' => $this->filled('background_image') ? trim((string) $this->input('background_image')) : null,
            'background_color' => $this->filled('background_color') ? trim((string) $this->input('background_color')) : '#7c2d12',
            'text_color' => $this->filled('text_color') ? trim((string) $this->input('text_color')) : '#ffffff',
            'cta_text' => $this->filled('cta_text') ? trim((string) $this->input('cta_text')) : null,
            'cta_link' => $this->filled('cta_link') ? trim((string) $this->input('cta_link')) : null,
            'overlay_opacity' => (int) $this->input('overlay_opacity', 40),
            'marquee_speed' => (int) $this->input('marquee_speed', 30),
            'autoplay_interval' => (int) $this->input('autoplay_interval', 5000),
            'display_order' => (int) $this->input('display_order', 0),
            'items' => is_array($items) ? array_values($items) : [],
            'source_type' => mb_strtolower(trim((string) $this->input('source_type', 'manual'))),
            'source_limit' => (int) $this->input('source_limit', 5),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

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
            'menu_id' => ['nullable', 'integer', Rule::exists('temple_menus', 'id')->whereNull('deleted_at')],
            'display_type' => ['required', 'integer', 'between:1,6'],
            'hero_mode' => ['required', 'string', Rule::in(TempleHero::HERO_MODES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'background_image' => ['nullable', 'string', 'max:255'],
            'background_color' => ['nullable', 'string', 'max:30'],
            'text_color' => ['nullable', 'string', 'max:30'],
            'cta_text' => ['nullable', 'string', 'max:100'],
            'cta_link' => ['nullable', 'string', 'max:500'],
            'overlay_opacity' => ['required', 'integer', 'between:0,95'],
            'marquee_speed' => ['required', 'integer', 'between:5,120'],
            'autoplay_interval' => ['required', 'integer', 'between:1500,20000'],
            'display_order' => ['required', 'integer', 'between:0,9999'],
            'items' => ['nullable', 'array', 'max:20'],
            'items.*.title' => ['nullable', 'string', 'max:255'],
            'items.*.subtitle' => ['nullable', 'string', 'max:500'],
            'items.*.image' => ['nullable', 'string', 'max:500'],
            'items.*.link' => ['nullable', 'string', 'max:500'],
            'source_type' => ['required', 'string', Rule::in(self::VALID_SOURCE_TYPES)],
            'source_limit' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
