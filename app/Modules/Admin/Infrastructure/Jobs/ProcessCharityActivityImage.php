<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Models\CharityActivity;
use App\Models\TempleMedia;
use App\Models\TempleMediaFolder;
use App\Models\TempleModelHasMedia;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Class ProcessCharityActivityImage
 *
 * Background/synchronous job that optimizes and persists charity activity images,
 * and maintains records in media_folders, temple_media, and model_has_media.
 */
class ProcessCharityActivityImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public function __construct(
        protected string $tempPath,
        protected int $charityActivityId,
        protected string $collection = 'thumbnail',
        protected ?string $oldPath = null
    ) {}

    public function handle(): void
    {
        try {
            Log::info('ProcessCharityActivityImage START', [
                'id' => $this->charityActivityId,
                'collection' => $this->collection,
                'tempPath' => $this->tempPath,
                'oldPath' => $this->oldPath,
            ]);

            $activity = CharityActivity::findOrFail($this->charityActivityId);
            $disk = Storage::disk('public');

            $cleanTempPath = ltrim(str_replace('storage/', '', $this->tempPath), '/');

            if (! $disk->exists($cleanTempPath)) {
                Log::warning("Temp file not found, maybe already processed: {$this->tempPath}");

                return;
            }

            $fullTempPath = $disk->path($cleanTempPath);

            $filename = Str::random(40).'.jpg';
            $targetDir = 'charity-activities/'.($this->collection === 'banner' ? 'banners' : 'thumbnails');

            if (! $disk->exists($targetDir)) {
                $disk->makeDirectory($targetDir);
            }

            $finalDiskPath = $targetDir.'/'.$filename;
            $dbPath = 'storage/'.$finalDiskPath;

            $width = null;
            $height = null;

            try {
                $manager = new ImageManager(new Driver);
                $img = $manager->read($fullTempPath);

                if ($this->collection === 'banner') {
                    $img->scale(width: 1200);
                } else {
                    $img->scale(width: 800);
                }

                $disk->put($finalDiskPath, (string) $img->toJpeg(85));
                $width = $img->width();
                $height = $img->height();
            } catch (\Throwable $imgEx) {
                Log::warning('Intervention image processing skipped or failed, copying raw file: '.$imgEx->getMessage());
                $disk->copy($cleanTempPath, $finalDiskPath);
            }

            // Update model column
            $activity->update([
                $this->collection => $dbPath,
            ]);

            // Register in media_folders, temple_media, and model_has_media per AGENT.md Section 1.3
            try {
                $folder = TempleMediaFolder::firstOrCreate(
                    ['slug' => 'hoat-dong-thien-nguyen'],
                    [
                        'name' => 'Hoạt động thiện nguyện',
                        'path' => 'charity-activities',
                        'description' => 'Thư mục chứa ảnh hoạt động thiện nguyện',
                        'created_by' => $activity->created_by ?? 1,
                        'updated_by' => $activity->updated_by ?? 1,
                    ]
                );

                $fileSize = $disk->exists($finalDiskPath) ? $disk->size($finalDiskPath) : 0;

                $media = TempleMedia::create([
                    'folder_id' => $folder?->id,
                    'disk' => 'public',
                    'path' => $finalDiskPath,
                    'url' => $dbPath,
                    'file_name' => $filename,
                    'original_name' => basename($this->tempPath),
                    'mime_type' => 'image/jpeg',
                    'extension' => 'jpg',
                    'size' => $fileSize,
                    'width' => $width,
                    'height' => $height,
                    'title' => $activity->title.($this->collection === 'banner' ? ' (Banner)' : ' (Thumbnail)'),
                    'is_public' => true,
                    'created_by' => $activity->created_by ?? 1,
                    'updated_by' => $activity->updated_by ?? 1,
                ]);

                TempleModelHasMedia::updateOrCreate(
                    [
                        'model_type' => CharityActivity::class,
                        'model_id' => $activity->id,
                        'collection_name' => $this->collection,
                    ],
                    [
                        'media_id' => $media->id,
                        'name' => ($this->collection === 'banner' ? 'Ảnh bìa: ' : 'Ảnh đại diện: ').$activity->title,
                        'order_column' => 1,
                        'created_by' => $activity->created_by ?? 1,
                        'updated_by' => $activity->updated_by ?? 1,
                    ]
                );
            } catch (\Throwable $mediaEx) {
                Log::warning('Could not record temple_media or model_has_media entry: '.$mediaEx->getMessage());
            }

            // Clean up old file if present
            if ($this->oldPath) {
                $relativeOldPath = ltrim(str_replace('storage/', '', $this->oldPath), '/');
                if ($relativeOldPath && $disk->exists($relativeOldPath) && $relativeOldPath !== $finalDiskPath) {
                    $disk->delete($relativeOldPath);
                }
            }

            // Remove temporary upload
            if ($disk->exists($cleanTempPath) && $cleanTempPath !== $finalDiskPath) {
                $disk->delete($cleanTempPath);
            }

            Log::info("ProcessCharityActivityImage SUCCESS for ID: {$this->charityActivityId} ({$this->collection})");

        } catch (\Throwable $e) {
            Log::error('ProcessCharityActivityImage FAILED', [
                'id' => $this->charityActivityId,
                'collection' => $this->collection,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
