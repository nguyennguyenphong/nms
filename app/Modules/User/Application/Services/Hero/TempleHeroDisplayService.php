<?php

declare(strict_types=1);

namespace App\Modules\User\Application\Services\Hero;

use App\Models\Retreat;
use App\Models\TempleEvent;
use App\Models\TempleHero;
use App\Models\TempleNews;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class TempleHeroDisplayService
{
    public const CACHE_KEY_PREFIX = 'public:temple_heroes:v1:';

    /**
     * Fetch active hero sections for public website rendering.
     * Returns an empty array safely when none are configured or table is absent.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getActiveHeroes(?int $menuId = null): array
    {
        try {
            $heroes = [];

            if (Schema::hasTable('temple_heroes')) {
                $cacheKey = self::CACHE_KEY_PREFIX.($menuId !== null ? (string) $menuId : 'all');
                $heroes = Cache::remember($cacheKey, now()->addMinutes(30), fn (): array => $this->queryActiveHeroes($menuId));
            }

            return $heroes;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function queryActiveHeroes(?int $menuId): array
    {
        return TempleHero::query()
            ->where('is_active', true)
            ->when($menuId !== null, static fn ($q) => $q->where(static function ($sub) use ($menuId): void {
                $sub->where('menu_id', $menuId)->orWhereNull('menu_id');
            }))
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->get()
            ->map(fn (TempleHero $hero): array => $this->transformHero($hero))
            ->values()
            ->all();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_PREFIX.'all');
    }

    /**
     * @return array<string, mixed>
     */
    private function transformHero(TempleHero $hero): array
    {
        $items = is_array($hero->items) ? array_values($hero->items) : [];
        if ($items === [] && $hero->source_type !== null && $hero->source_type !== 'manual') {
            $items = $this->resolveSourceItems($hero->source_type, max(1, (int) ($hero->source_limit ?? 5)));
        }

        return [
            'id' => (int) $hero->id,
            'slug' => $hero->slug,
            'hero_mode' => $hero->hero_mode ?: 'image_text',
            'title' => $hero->title,
            'description' => $hero->description,
            'background_image' => $hero->background_image,
            'background_color' => $hero->background_color ?: '#7c2d12',
            'text_color' => $hero->text_color ?: '#ffffff',
            'cta_text' => $hero->cta_text,
            'cta_link' => $hero->cta_link,
            'overlay_opacity' => (int) ($hero->overlay_opacity ?? 40),
            'marquee_speed' => max(5, (int) ($hero->marquee_speed ?? 30)),
            'autoplay_interval' => max(1500, (int) ($hero->autoplay_interval ?? 5000)),
            'items' => $items,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolveSourceItems(string $sourceType, int $limit): array
    {
        if ($sourceType === 'latest_news' && Schema::hasTable('temple_news')) {
            return TempleNews::query()
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->limit($limit)
                ->get(['title', 'summary', 'featured_image', 'slug'])
                ->map(static fn (TempleNews $n): array => [
                    'title' => $n->title,
                    'subtitle' => $n->summary,
                    'image' => $n->featured_image,
                    'link' => route('news.show', ['slug' => $n->slug]),
                ])
                ->all();
        }

        if ($sourceType === 'upcoming_event' && Schema::hasTable('temple_events')) {
            return TempleEvent::query()
                ->where('is_active', true)
                ->orderByDesc('start_date')
                ->limit($limit)
                ->get(['title', 'short_description', 'featured_image'])
                ->map(static fn (TempleEvent $e): array => [
                    'title' => $e->title,
                    'subtitle' => $e->short_description,
                    'image' => $e->featured_image,
                    'link' => null,
                ])
                ->all();
        }

        return $this->resolveRetreatItems($sourceType, $limit);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolveRetreatItems(string $sourceType, int $limit): array
    {
        if ($sourceType !== 'featured_retreat' || ! Schema::hasTable('retreats')) {
            return [];
        }

        return Retreat::query()
            ->where('is_active', true)
            ->orderByDesc('id')
            ->limit($limit)
            ->get(['title', 'description', 'featured_image'])
            ->map(static fn (Retreat $r): array => [
                'title' => $r->title,
                'subtitle' => $r->description,
                'image' => $r->featured_image,
                'link' => route('ritual-retreat.index'),
            ])
            ->all();
    }
}
