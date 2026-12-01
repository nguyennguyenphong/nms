<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;

class RoleObserver
{
    protected ActivityLogService $logger;

    public function __construct()
    {
        $this->logger = app(ActivityLogService::class);
    }

    public function created($role): void
    {
        $this->logger->log('create', $role, [], $role->toArray());
    }

    public function updated($role): void
    {
        $changes = $role->getChanges();
        if (! empty($changes)) {
            $this->logger->log('update', $role, $role->getOriginal(), $changes);
        }
    }

    public function deleted($role): void
    {
        $this->logger->log('delete', $role, $role->getOriginal());
    }
}
