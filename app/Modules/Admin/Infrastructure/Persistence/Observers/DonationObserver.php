<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Observer for listening to Eloquent events on Donation model.
 * Automatically logs database mutations (create, update, delete) to activity logs.
 */
class DonationObserver
{
    protected ActivityLogService $logger;

    /**
     * Create a new DonationObserver instance.
     *
     * @param  ActivityLogService  $logger  Activity logger service dependency.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the Donation "created" event.
     *
     * @param  Model  $model  The created model instance.
     */
    public function created(Model $model): void
    {
        Cache::forget(DonationService::STATS_CACHE_KEY);

        $this->logger->log('create', $model, [], $model->toArray());
    }

    /**
     * Handle the Donation "updated" event.
     *
     * @param  Model  $model  The updated model instance.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            Cache::forget(DonationService::STATS_CACHE_KEY);

            $oldValues = array_intersect_key($model->getOriginal(), $changes);
            $this->logger->log('update', $model, $oldValues, $changes);
        }
    }

    /**
     * Handle the Donation "deleted" event.
     *
     * @param  Model  $model  The deleted model instance.
     */
    public function deleted(Model $model): void
    {
        Cache::forget(DonationService::STATS_CACHE_KEY);

        $this->logger->log('delete', $model, $model->getOriginal(), []);
    }
}
