<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Models\TempleInfo;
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

class ProcessTempleLogo implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Increase the number of retries if the Job fails due to disk congestion or a busy server.
     */
    public $tries = 3;

    public function __construct(
        protected string $tempPath,
        protected int $templeInfoId,
        protected ?string $oldPath = null
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        try {
            Log::info('ProcessTempleLogo START', [
                'id' => $this->templeInfoId,
                'tempPath' => $this->tempPath,
                'oldPath' => $this->oldPath,
            ]);

            $templeInfo = TempleInfo::findOrFail($this->templeInfoId);
            $disk = Storage::disk('public');

            if (! $disk->exists($this->tempPath)) {
                Log::warning("Temp logo file not found, maybe already processed: {$this->tempPath}");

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

            // Update Eloquent database model reference path
            $templeInfo->update([
                'logo' => $finalPath,
            ]);

            // Clear historical obsolete storage objects if present
            if ($this->oldPath && $disk->exists($this->oldPath)) {
                $disk->delete($this->oldPath);
            }

            // Remove initial staging directory reference object
            $disk->delete($this->tempPath);

            Log::info("ProcessTempleLogo SUCCESS for ID: {$this->templeInfoId}");

        } catch (\Throwable $e) {
            Log::error('ProcessTempleLogo FAILED', [
                'id' => $this->templeInfoId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
