<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class TempleEventObserver
{
    protected ActivityLogService $logger;

    /**
     * Use Laravel's standard Dependency Injection instead of calling the app() helper function.
     */
    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Task: Create a new record
     */
    public function created(Model $templEvent): void
    {
        // When creating a new array, old_values ​​is an empty array, and new_values ​​is the entire data being created.
        $this->logger->log('create', $templEvent, [], $templEvent->toArray());
    }

    /**
     * Task: Update record (Data optimized for leanness)
     */
    public function updated(Model $templEvent): void
    {
        $changes = $templEvent->getChanges();

        // Remove the updated_at field from the list of changes if it updates automatically on its own.
        unset($changes['updated_at']);

        if (! empty($changes)) {
            // Get the exact OLD values ​​of the EXACT fields that have just been changed.
            $oldValues = array_intersect_key($templEvent->getOriginal(), $changes);

            $this->logger->log('update', $templEvent, $oldValues, $changes);
        }
    }

    /**
     * Task: Delete record
     */
    public function deleted(Model $templEvent): void
    {
        // Pass an empty array [] to the last new_values ​​parameter to correctly structure the function.
        $this->logger->log('delete', $templEvent, $templEvent->getOriginal(), []);
    }
}
