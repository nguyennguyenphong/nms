<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

/**
 * Observer for listening to Eloquent events on DonationFund model.
 * Automatically logs database mutations (create, update, delete) to activity logs.
 */
class DonationFundObserver
{
    protected ActivityLogService $logger;

    /**
     * Create a new DonationFundObserver instance.
     *
     * @param  ActivityLogService  $logger  Activity logger service dependency.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the DonationFund "created" event.
     *
     * @param  Model  $model  The created model instance.
     */
    public function created(Model $model): void
    {
        $this->logger->log('create', $model, [], $model->toArray());
    }

    /**
     * Handle the DonationFund "updated" event.
     *
     * @param  Model  $model  The updated model instance.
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
     * Handle the DonationFund "deleted" event.
     *
     * @param  Model  $model  The deleted model instance.
     */
    public function deleted(Model $model): void
    {
        $this->logger->log('delete', $model, $model->getOriginal(), []);
    }
}
