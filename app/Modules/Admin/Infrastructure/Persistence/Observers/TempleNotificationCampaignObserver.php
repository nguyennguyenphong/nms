<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TempleNotificationCampaignObserver
 *
 * Observes Eloquent events on TempleNotificationCampaign model and records activity logs.
 */
class TempleNotificationCampaignObserver
{
    /**
     * Activity log service instance.
     */
    protected ActivityLogService $logger;

    /**
     * TempleNotificationCampaignObserver constructor.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the TempleNotificationCampaign "created" event.
     */
    public function created(Model $model): void
    {
        $this->logger->log('create', $model, [], $model->toArray());
    }

    /**
     * Handle the TempleNotificationCampaign "updated" event.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            $oldValues = array_intersect_key($model->getOriginal(), $changes);
            $this->logger->log('update', $model, $oldValues, $changes);
        }
    }

    /**
     * Handle the TempleNotificationCampaign "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->logger->log('delete', $model, $model->getOriginal(), []);
    }
}
