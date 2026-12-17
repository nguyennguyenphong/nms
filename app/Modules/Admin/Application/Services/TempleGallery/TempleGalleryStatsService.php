<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class TempleGalleryStatsService
{
    public const STATS_CACHE_KEY = 'temple_gallery_stats';

    public function __construct(
        protected TempleGalleryRepositoryInterface $repository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, featured: int}
     */
    public function getStats(): array
    {
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
            fn (): array => $this->repository->getStats()
        );
    }

    public function forgetStats(): void
    {
        Cache::forget(self::STATS_CACHE_KEY);
    }

    public function getTotalGalleries(): int
    {
        return $this->getStats()['total'];
    }

    public function getPublishedGalleriesCount(): int
    {
        return $this->getStats()['active'];
    }

    public function getDraftGalleriesCount(): int
    {
        return $this->getStats()['hidden'];
    }

    public function getFeaturedGalleriesCount(): int
    {
        return $this->getStats()['featured'];
    }

    public function getTotalDeletedData(): int
    {
        return $this->getStats()['deleted'];
    }

    /**
     * @return array{total: int, published: int, draft: int, featured: int, deleted: int}
     */
    public function getMetrics(): array
    {
        $stats = $this->getStats();

        return [
            'total' => $stats['total'],
            'published' => $stats['active'],
            'draft' => $stats['hidden'],
            'featured' => $stats['featured'],
            'deleted' => $stats['deleted'],
        ];
    }
}
