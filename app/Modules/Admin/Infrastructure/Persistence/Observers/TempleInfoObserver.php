<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use Illuminate\Support\Facades\Cache;

class TempleInfoObserver
{
    protected ActivityLogService $logger;

    private const CACHE_KEY = 'admin_temple_info_settings';

    /**
     * TempleInfoObserver constructor.
     * Use Constructor Dependency Injection instead of the app() helper.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the TempleInfo "created" event.
     * Clear system cache and log the full creation details.
     */
    public function created(TempleInfo $templeInfo): void
    {
        Cache::forget(self::CACHE_KEY);

        $this->logger->log('create', $templeInfo, [], $templeInfo->toArray());
    }

    /**
     * Handle the TempleInfo "updated" event.
     * Clear system cache and log only the exact fields that were mutated.
     */
    public function updated(TempleInfo $templeInfo): void
    {
        Cache::forget(self::CACHE_KEY);

        $changes = $templeInfo->getChanges();

        // Exclude automatic timestamps from the audit log differences if necessary
        unset($changes['updated_at']);

        if (! empty($changes)) {
            // Intersect to extract only the old values of the fields that actually changed
            $oldValues = array_intersect_key($templeInfo->getOriginal(), $changes);

            $this->logger->log('update', $templeInfo, $oldValues, $changes);
        }
    }

    /**
     * Handle the TempleInfo "deleted" event.
     * Precautionary cleanup in case system configuration data is reset or hard deleted.
     */
    public function deleted(TempleInfo $templeInfo): void
    {
        Cache::forget(self::CACHE_KEY);

        // Pass an empty array to the 4th parameter (new_values) to match the service signature
        $this->logger->log('delete', $templeInfo, $templeInfo->getOriginal(), []);
    }
}
