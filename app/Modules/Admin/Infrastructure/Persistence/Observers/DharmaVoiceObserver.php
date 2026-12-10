<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Observers;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class DharmaVoiceObserver
{
    public function __construct(
        protected ActivityLogService $logger
    ) {}

    public function created(Model $voice): void
    {
        Cache::forget(DharmaVoiceService::STATS_CACHE_KEY);
        $this->logger->log('create', $voice, [], $voice->toArray());
    }

    public function updated(Model $voice): void
    {
        $changes = $voice->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            Cache::forget(DharmaVoiceService::STATS_CACHE_KEY);
            $oldValues = array_intersect_key($voice->getOriginal(), $changes);
            $this->logger->log('update', $voice, $oldValues, $changes);
        }
    }

    public function deleted(Model $voice): void
    {
        Cache::forget(DharmaVoiceService::STATS_CACHE_KEY);
        $this->logger->log('delete', $voice, $voice->getOriginal(), []);
    }
}
