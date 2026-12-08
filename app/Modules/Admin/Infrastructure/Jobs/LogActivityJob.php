<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Modules\Admin\Application\Contracts\Repositories\ActivityLogRepositoryInterface;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogActivityJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [5, 15, 30];

    /**
     * @param  array<string, mixed>  $logData
     */
    public function __construct(protected array $logData) {}

    public function handle(ActivityLogRepositoryInterface $repository): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $repository->save($this->logData);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to persist ActivityLog job', [
            'action' => $this->logData['action'] ?? null,
            'table_name' => $this->logData['table_name'] ?? null,
            'request_id' => $this->logData['request_id'] ?? null,
            'error' => $exception->getMessage(),
        ]);
    }
}
