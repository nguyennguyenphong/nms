<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncModelMediaJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /**
     * @param  array<string, list<string>>  $collections
     * @param  array{slug: string, name: string, path: string, description?: string}  $folderConfig
     */
    public function __construct(
        public readonly string $modelType,
        public readonly int $modelId,
        public readonly array $collections,
        public readonly array $folderConfig,
        public readonly ?int $actorId = null,
        public readonly ?string $labelPrefix = null,
    ) {}

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [5, 15, 30];
    }

    public function handle(ModelMediaSyncService $mediaSyncService): void
    {
        $mediaSyncService->sync(
            modelType: $this->modelType,
            modelId: $this->modelId,
            collections: $this->collections,
            folderConfig: $this->folderConfig,
            actorId: $this->actorId,
            labelPrefix: $this->labelPrefix,
        );
    }
}
