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

class LogSecurityJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
}
