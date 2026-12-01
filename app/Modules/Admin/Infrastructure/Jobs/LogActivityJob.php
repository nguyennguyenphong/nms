<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LogActivityJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected array $logData)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(ActivityLogRepositoryInterface $repository): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $repository->save($this->logData);
    }
}
