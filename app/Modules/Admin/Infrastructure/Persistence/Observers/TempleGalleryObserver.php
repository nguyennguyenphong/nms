<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\TempleGallery\TempleGalleryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TempleGalleryObserver
{
    public function __construct(
        protected ActivityLogService $logger,
    ) {}

    public function created(Model $templeGallery): void
    {
        Cache::forget(TempleGalleryService::STATS_CACHE_KEY);
        $this->logger->log('create', $templeGallery, [], $templeGallery->toArray());
    }

    public function updated(Model $templeGallery): void
    {
        Cache::forget(TempleGalleryService::STATS_CACHE_KEY);
        $changes = $templeGallery->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            $oldValues = array_intersect_key($templeGallery->getOriginal(), $changes);
            $this->logger->log('update', $templeGallery, $oldValues, $changes);
        }
    }

    public function deleted(Model $templeGallery): void
    {
        Cache::forget(TempleGalleryService::STATS_CACHE_KEY);
        $this->logger->log('delete', $templeGallery, $templeGallery->getOriginal(), []);
    }
}
