<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Modules\Admin\Application\Contracts\Repositories\SecurityLogRepositoryInterface;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogSecurityJob implements ShouldQueue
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

    public function handle(SecurityLogRepositoryInterface $repository): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $repository->save($this->logData);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to persist SecurityLog job', [
            'event_type' => $this->logData['event_type'] ?? null,
            'target_account' => $this->logData['target_account'] ?? null,
            'request_id' => $this->logData['request_id'] ?? null,
            'error' => $exception->getMessage(),
        ]);
    }
}
