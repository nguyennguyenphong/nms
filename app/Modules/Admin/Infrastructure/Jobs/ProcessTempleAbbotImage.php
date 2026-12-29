<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Models\TempleAbbot;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProcessTempleAbbotImage implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Increase the number of retries if the Job fails due to disk congestion or a busy server.
     */
    public $tries = 3;

    public function __construct(
        protected string $tempPath,
        protected int $templeAbbotId,
        protected ?string $oldPath = null
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        try {
            Log::info('ProcessTempleAbbotImage START', [
                'id' => $this->templeAbbotId,
                'tempPath' => $this->tempPath,
                'oldPath' => $this->oldPath,
            ]);

            $templeAbbot = TempleAbbot::findOrFail($this->templeAbbotId);
            $disk = Storage::disk('public');

            if (! $disk->exists($this->tempPath)) {
                Log::warning("Temp file not found, maybe already processed: {$this->tempPath}");

                return;
            }

            $fullTempPath = $disk->path($this->tempPath);

            $processed = app(\App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::class)
                ->processAndStoreFromPath(
                    absolutePath: $fullTempPath,
                    preset: \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_AVATAR,
                    originalName: basename($this->tempPath),
                    diskName: 'public',
                );

            $finalPath = $processed['path'];

            $templeAbbot->update([
                'avatar' => $finalPath,
            ]);

            if ($this->oldPath && $disk->exists($this->oldPath)) {
                $disk->delete($this->oldPath);
            }

            $disk->delete($this->tempPath);

            Log::info("ProcessTempleAbbotImage SUCCESS for ID: {$this->templeAbbotId}");

        } catch (\Throwable $e) {
            Log::error('ProcessTempleAbbotImage FAILED', [
                'id' => $this->templeAbbotId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
