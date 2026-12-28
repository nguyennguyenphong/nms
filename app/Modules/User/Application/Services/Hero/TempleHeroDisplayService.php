<?php

declare(strict_types=1);

namespace App\Modules\User\Application\Services\Hero;

use App\Models\CharityActivity;
use App\Models\DharmaVoice;
use App\Models\Monastic;
use App\Models\Retreat;
use App\Models\TempleEvent;
use App\Models\TempleGallery;
use App\Models\TempleHero;
use App\Models\TempleNews;
use App\Models\TempleScripture;
use App\Models\TempleWebAnnouncement;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class TempleHeroDisplayService
{
    public const CACHE_KEY_PREFIX = 'public:temple_heroes:v2:';

    public const CACHE_VERSION_KEY = 'public:temple_heroes:version';

    /**
     * Fetch active hero sections for public website rendering.
     * Returns an empty array safely when none are configured or table is absent.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getActiveHeroes(?int $menuId = null): array
    {
        try {
            if (! Schema::hasTable('temple_heroes')) {
                return [];
            }

            $version = $this->getCacheVersion();
            $cacheKey = self::CACHE_KEY_PREFIX."{$version}:".($menuId !== null ? (string) $menuId : 'all');

            return Cache::remember(
                $cacheKey,
                now()->addMinutes(30),
                fn (): array => $this->queryActiveHeroes($menuId),
            );
        } catch (\Throwable) {
            return [];
        }
    }

    public function clearCache(): void
    {
        try {
            $next = $this->getCacheVersion() + 1;
            Cache::forever(self::CACHE_VERSION_KEY, $next);
        } catch (\Throwable) {
            // Ignore cache driver failures during non-critical invalidation.
        }
    }

    private function getCacheVersion(): int
    {
        $version = Cache::get(self::CACHE_VERSION_KEY);
        if (is_numeric($version) && (int) $version > 0) {
            return (int) $version;
        }

        Cache::forever(self::CACHE_VERSION_KEY, 1);

        return 1;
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

    /**
     * @return array<string, mixed>
     */
    private function transformHero(TempleHero $hero): array
    {
        $items = is_array($hero->items) ? array_values($hero->items) : [];
        if ($items === [] && $hero->source_type !== null && $hero->source_type !== 'manual') {
            $items = $this->resolveSourceItems($hero->source_type, max(1, (int) ($hero->source_limit ?? 5)));
        }

        $sanitizedItems = array_map(fn (mixed $item): array => is_array($item) ? [
            'title' => (string) ($item['title'] ?? ''),
            'subtitle' => (string) ($item['subtitle'] ?? ''),
            'image' => $this->sanitizeUrl($item['image'] ?? null),
            'link' => $this->sanitizeUrl($item['link'] ?? null),
        ] : [
            'title' => '',
            'subtitle' => '',
            'image' => null,
            'link' => null,
        ], $items);

        return [
            'id' => (int) $hero->id,
            'slug' => $hero->slug,
            'hero_mode' => $hero->hero_mode ?: 'image_text',
            'title' => $hero->title,
            'description' => $hero->description,
            'background_image' => $this->sanitizeUrl($hero->background_image),
            'background_color' => $hero->background_color ?: '#7c2d12',
            'text_color' => $hero->text_color ?: '#ffffff',
            'cta_text' => $hero->cta_text,
            'cta_link' => $this->sanitizeUrl($hero->cta_link),
            'overlay_opacity' => (int) ($hero->overlay_opacity ?? 40),
            'marquee_speed' => max(5, (int) ($hero->marquee_speed ?? 30)),
            'autoplay_interval' => max(1500, (int) ($hero->autoplay_interval ?? 5000)),
            'items' => $sanitizedItems,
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
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'summary', 'thumbnail', 'banner', 'slug'])
                ->map(static fn (TempleNews $n): array => [
                    'title' => $n->title,
                    'subtitle' => $n->summary,
                    'image' => $n->banner ?: $n->thumbnail,
                    'link' => route('news.show', ['slug' => $n->slug]),
                ])
                ->all();
        }

        if ($sourceType === 'upcoming_event' && Schema::hasTable('temple_events')) {
            return TempleEvent::query()
                ->whereIn('status', ['published', 'upcoming', 'ongoing'])
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'description', 'thumbnail', 'banner'])
                ->map(static fn (TempleEvent $e): array => [
                    'title' => $e->title,
                    'subtitle' => $e->description,
                    'image' => $e->banner ?: $e->thumbnail,
                    'link' => route('ritual-retreat.index'),
                ])
                ->all();
        }

        if ($sourceType === 'featured_retreat' && Schema::hasTable('retreats')) {
            return Retreat::query()
                ->whereIn('status', ['published', 'upcoming', 'ongoing'])
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['retreat_name', 'description', 'thumbnail', 'banner'])
                ->map(static fn (Retreat $r): array => [
                    'title' => $r->retreat_name,
                    'subtitle' => $r->description,
                    'image' => $r->banner ?: $r->thumbnail,
                    'link' => route('ritual-retreat.index'),
                ])
                ->all();
        }

        if ($sourceType === 'latest_dharma_voice' && Schema::hasTable('temple_dharma_voices')) {
            return DharmaVoice::query()
                ->where('status', 'published')
                ->orderByDesc('is_featured')
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'description', 'thumbnail'])
                ->map(static fn (DharmaVoice $d): array => [
                    'title' => $d->title,
                    'subtitle' => $d->description,
                    'image' => $d->thumbnail,
                    'link' => route('dharma-voice.index'),
                ])
                ->all();
        }

        if ($sourceType === 'featured_scripture' && Schema::hasTable('temple_scriptures')) {
            return TempleScripture::query()
                ->where('is_public', true)
                ->orderByDesc('is_featured')
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'summary', 'cover_image'])
                ->map(static fn (TempleScripture $s): array => [
                    'title' => $s->title,
                    'subtitle' => $s->summary,
                    'image' => $s->cover_image,
                    'link' => route('dharma-voice.index'),
                ])
                ->all();
        }

        if ($sourceType === 'featured_gallery' && Schema::hasTable('temple_galleries')) {
            return TempleGallery::query()
                ->where('status', 'published')
                ->orderByDesc('is_featured')
                ->orderBy('display_order')
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'description', 'thumbnail', 'banner'])
                ->map(static fn (TempleGallery $g): array => [
                    'title' => $g->title,
                    'subtitle' => $g->description,
                    'image' => $g->banner ?: $g->thumbnail,
                    'link' => route('gallery.index'),
                ])
                ->all();
        }

        if ($sourceType === 'latest_announcement' && Schema::hasTable('temple_web_announcements')) {
            return TempleWebAnnouncement::query()
                ->whereIn('status', ['published', 'active', 'dispatched'])
                ->orderByDesc('is_pinned')
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'summary', 'action_url'])
                ->map(fn (TempleWebAnnouncement $a): array => [
                    'title' => $a->title,
                    'subtitle' => $a->summary,
                    'image' => null,
                    'link' => $this->sanitizeUrl($a->action_url) ?? route('home.index'),
                ])
                ->all();
        }

        if ($sourceType === 'monastic_list' && Schema::hasTable('monastics')) {
            return Monastic::query()
                ->where('is_published', true)
                ->orderBy('display_order')
                ->orderBy('id')
                ->limit($limit)
                ->get(['dharma_name', 'role_at_temple', 'avatar'])
                ->map(static fn (Monastic $m): array => [
                    'title' => $m->dharma_name,
                    'subtitle' => $m->role_at_temple,
                    'image' => $m->avatar,
                    'link' => route('monastic.index'),
                ])
                ->all();
        }

        if ($sourceType === 'charity_activity' && Schema::hasTable('charity_activities')) {
            return CharityActivity::query()
                ->whereIn('status', ['published', 'active', 'ongoing', 'upcoming'])
                ->orderByDesc('id')
                ->limit($limit)
                ->get(['title', 'description', 'thumbnail', 'banner'])
                ->map(static fn (CharityActivity $c): array => [
                    'title' => $c->title,
                    'subtitle' => $c->description,
                    'image' => $c->banner ?: $c->thumbnail,
                    'link' => route('home.index'),
                ])
                ->all();
        }

        return [];
    }

    private function sanitizeUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, 'storage/')) {
            return '/'.$trimmed;
        }

        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        $scheme = parse_url($trimmed, PHP_URL_SCHEME);
        if (is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true)) {
            return $trimmed;
        }

        return null;
    }
}
