<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class DharmaVoiceCategoryObserver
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
    public function created(Model $category): void
    {
        $this->logger->log('create', $category, [], $category->toArray());
    }

    /**
     * Task: Update record (Data optimized for leanness)
     */
    public function updated(Model $category): void
    {
        $changes = $category->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            $oldValues = array_intersect_key($category->getOriginal(), $changes);
            $this->logger->log('update', $category, $oldValues, $changes);
        }
    }

    /**
     * Task: Delete record
     */
    public function deleted(Model $category): void
    {
        $this->logger->log('delete', $category, $category->getOriginal(), []);
    }
}
