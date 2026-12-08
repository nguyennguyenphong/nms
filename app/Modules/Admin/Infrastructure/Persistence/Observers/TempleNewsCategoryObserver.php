<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TempleNewsCategoryObserver
{
    protected ActivityLogService $logger;

    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    public function created(Model $model): void
    {
        Cache::forget(TempleNewsCategoryService::STATS_CACHE_KEY);

        $this->logger->log('create', $model, [], $model->toArray());
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            Cache::forget(TempleNewsCategoryService::STATS_CACHE_KEY);

            $oldValues = array_intersect_key($model->getOriginal(), $changes);
            $this->logger->log('update', $model, $oldValues, $changes);
        }
    }

    public function deleted(Model $model): void
    {
        Cache::forget(TempleNewsCategoryService::STATS_CACHE_KEY);

        $this->logger->log('delete', $model, $model->getOriginal(), []);
    }
}
