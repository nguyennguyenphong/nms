<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleGalleryCategoryRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class TempleGalleryCategoryStatsService
{
    public const STATS_CACHE_KEY = 'temple_gallery_category_stats';

    public function __construct(
        protected TempleGalleryCategoryRepositoryInterface $repository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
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

    public function getTotalCategories(): int
    {
        return $this->getStats()['total'];
    }

    public function getActiveCategories(): int
    {
        return $this->getStats()['active'];
    }

    public function getHiddenCategories(): int
    {
        return $this->getStats()['hidden'];
    }

    public function getTotalDeletedData(): int
    {
        return $this->getStats()['deleted'];
    }
}
