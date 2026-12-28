<?php

declare(strict_types=1);

namespace App\Modules\User\Application\Services\Faq;

use App\Models\Faq;
use App\Modules\Admin\Domain\Enums\FaqCategory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class FaqDisplayService
{
    public const CACHE_KEY_PREFIX = 'public:faqs:v1:';

    public const CACHE_VERSION_KEY = 'public:faqs:version';

    /**
     * Fetch active FAQs ordered for public display.
     * Returns an empty array safely when none are configured or table is absent.
     *
     * @return array<int, array{id: int, slug: string|null, category_key: string, category: string, question: string, answer: string}>
     */
    public function getActiveFaqs(): array
    {
        try {
            if (! Schema::hasTable('faqs')) {
                return [];
            }

            $version = $this->getCacheVersion();
            $locale = app()->getLocale();
            $cacheKey = self::CACHE_KEY_PREFIX."{$version}:{$locale}";

            return Cache::remember(
                $cacheKey,
                now()->addMinutes(30),
                fn (): array => $this->queryActiveFaqs(),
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
     * @return array<int, array{id: int, slug: string|null, category_key: string, category: string, question: string, answer: string}>
     */
    private function queryActiveFaqs(): array
    {
        return Faq::query()
            ->where('is_active', true)
            ->where('show_on_website', true)
            ->whereNotNull('answer')
            ->where('answer', '!=', '')
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->get(['id', 'slug', 'category', 'question', 'answer', 'is_featured'])
            ->map(static function (Faq $faq): array {
                $categoryKey = (string) ($faq->category ?: FaqCategory::General->value);
                $categoryLabel = FaqCategory::tryFrom($categoryKey)?->label() ?? ucfirst($categoryKey);

                return [
                    'id' => (int) $faq->id,
                    'slug' => $faq->slug,
                    'category_key' => $categoryKey,
                    'category' => $categoryLabel,
                    'question' => (string) $faq->question,
                    'answer' => (string) $faq->answer,
                    'is_featured' => (bool) $faq->is_featured,
                ];
            })
            ->values()
            ->all();
    }
}
