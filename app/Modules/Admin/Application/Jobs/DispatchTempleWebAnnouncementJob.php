<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Jobs;

use App\Models\TempleWebAnnouncement;
use App\Modules\Common\Application\Services\Announcement\UserAnnouncementService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchTempleWebAnnouncementJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [10, 30, 60];

    public function __construct(
        public readonly int $announcementId
    ) {
        $this->afterCommit();
    }

    public function handle(UserAnnouncementService $userAnnouncementService): void
    {
        $announcement = TempleWebAnnouncement::query()
            ->whereKey($this->announcementId)
            ->first();

        if ($announcement === null || $announcement->status !== 'published') {
            return;
        }

        $userAnnouncementService->dispatchToEligibleUsers($announcement);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Async announcement dispatch failed', [
            'announcement_id' => $this->announcementId,
            'exception' => $exception,
        ]);
    }
}
