<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Class CharityActivityObserver
 *
 * Observes CharityActivity model events to record audit logs in activity_log table.
 */
class CharityActivityObserver
{
    protected ActivityLogService $logger;

    /**
     * Injects ActivityLogService.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the CharityActivity "created" event.
     */
    public function created(Model $charityActivity): void
    {
        Cache::forget(CharityActivityService::STATS_CACHE_KEY);

        $this->logger->log('create', $charityActivity, [], $charityActivity->toArray());
    }

    /**
     * Handle the CharityActivity "updated" event.
     */
    public function updated(Model $charityActivity): void
    {
        $changes = $charityActivity->getChanges();

        // Exclude updated_at from the list of audited changes
        unset($changes['updated_at']);

        if (! empty($changes)) {
            Cache::forget(CharityActivityService::STATS_CACHE_KEY);

            $oldValues = array_intersect_key($charityActivity->getOriginal(), $changes);

            $this->logger->log('update', $charityActivity, $oldValues, $changes);
        }
    }

    /**
     * Handle the CharityActivity "deleted" event.
     */
    public function deleted(Model $charityActivity): void
    {
        Cache::forget(CharityActivityService::STATS_CACHE_KEY);

        $this->logger->log('delete', $charityActivity, $charityActivity->getOriginal(), []);
    }
}
