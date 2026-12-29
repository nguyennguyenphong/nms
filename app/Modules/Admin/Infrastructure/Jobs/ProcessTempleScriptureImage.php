<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Models\TempleMedia;
use App\Models\TempleModelHasMedia;
use App\Models\TempleScripture;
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

class ProcessTempleScriptureImage implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Increase the number of retries if the Job fails due to disk congestion or a busy server.
     */
    public $tries = 3;

    public function __construct(
        protected string $tempPath,
        protected int $templeScriptureId,
        protected ?string $oldPath = null
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }
        try {
            Log::info('ProcessTempleScriptureImage START', [
                'id' => $this->templeScriptureId,
                'tempPath' => $this->tempPath,
                'oldPath' => $this->oldPath,
            ]);

            $templeScripture = TempleScripture::findOrFail($this->templeScriptureId);
            $disk = Storage::disk('public');

            if (! $disk->exists($this->tempPath)) {
                Log::warning("Temp scripture image not found, maybe already processed: {$this->tempPath}");

                return;
            }

            $fullTempPath = $disk->path($this->tempPath);

            $processed = app(\App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::class)
                ->processAndStoreFromPath(
                    absolutePath: $fullTempPath,
                    preset: \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_THUMBNAIL,
                    originalName: basename($this->tempPath),
                    diskName: 'public',
                );

            $finalDiskPath = $processed['path'];
            $filename = $processed['file_name'];
            $dbPath = 'storage/'.$finalDiskPath;

            $templeScripture->update([
                'cover_image' => $dbPath,
            ]);

            try {
                $media = TempleMedia::create([
                    'disk' => 'public',
                    'path' => $finalDiskPath,
                    'url' => $dbPath,
                    'file_name' => $filename,
                    'original_name' => $processed['original_name'],
                    'mime_type' => $processed['mime_type'],
                    'extension' => $processed['extension'],
                    'size' => $processed['size'],
                    'width' => $processed['width'],
                    'height' => $processed['height'],
                    'conversions' => $processed['conversions'],
                    'is_optimized' => true,
                    'title' => $templeScripture->title,
                    'is_public' => true,
                    'created_by' => $templeScripture->created_by ?? 1,
                    'updated_by' => $templeScripture->updated_by ?? 1,
                ]);

                TempleModelHasMedia::updateOrCreate(
                    [
                        'model_type' => TempleScripture::class,
                        'model_id' => $templeScripture->id,
                        'collection_name' => 'cover_image',
                    ],
                    [
                        'media_id' => $media->id,
                        'name' => 'Ảnh bìa kinh sách: '.$templeScripture->title,
                        'order_column' => 1,
                    ]
                );
            } catch (\Throwable $mediaEx) {
                Log::warning('Could not record temple_media entry: '.$mediaEx->getMessage());
            }

            if ($this->oldPath) {
                $relativeOldPath = ltrim(str_replace('storage/', '', $this->oldPath), '/');
                if ($relativeOldPath && $disk->exists($relativeOldPath)) {
                    $disk->delete($relativeOldPath);
                }
            }

            $relativeTempPath = ltrim(str_replace('storage/', '', $this->tempPath), '/');
            if ($relativeTempPath && $disk->exists($relativeTempPath)) {
                $disk->delete($relativeTempPath);
            }

            Log::info("ProcessTempleScriptureImage SUCCESS for ID: {$this->templeScriptureId}");

        } catch (\Throwable $e) {
            Log::error('ProcessTempleScriptureImage FAILED', [
                'id' => $this->templeScriptureId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
