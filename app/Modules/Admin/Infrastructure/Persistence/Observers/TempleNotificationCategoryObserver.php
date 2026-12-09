<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TempleNotificationCategoryObserver
{
    public function __construct(
        protected ActivityLogService $logger,
    ) {}

    public function created(Model $templeNotificationCategory): void
    {
        Cache::forget(TempleNotificationCategoryService::STATS_CACHE_KEY);
        $this->logger->log('create', $templeNotificationCategory, [], $templeNotificationCategory->toArray());
    }

    public function updated(Model $templeNotificationCategory): void
    {
        Cache::forget(TempleNotificationCategoryService::STATS_CACHE_KEY);
        $changes = $templeNotificationCategory->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            $oldValues = array_intersect_key($templeNotificationCategory->getOriginal(), $changes);
            $this->logger->log('update', $templeNotificationCategory, $oldValues, $changes);
        }
    }

    public function deleted(Model $templeNotificationCategory): void
    {
        Cache::forget(TempleNotificationCategoryService::STATS_CACHE_KEY);
        $this->logger->log('delete', $templeNotificationCategory, $templeNotificationCategory->getOriginal(), []);
    }
}
