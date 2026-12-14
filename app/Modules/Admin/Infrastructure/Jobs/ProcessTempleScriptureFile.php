<?php

namespace App\Modules\Admin\Infrastructure\Jobs;

use App\Models\TempleMedia;
use App\Models\TempleModelHasMedia;
use App\Models\TempleScripture;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessTempleScriptureFile implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Increase the number of retries if the Job fails due to disk congestion or a busy server.
     */
    public $tries = 3;

    public function __construct(
        protected string $tempPath,
        protected int $templeScriptureId,
        protected string $fileType, // 'pdf' or 'epub'
        protected ?string $oldPath = null
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        try {
            Log::info('ProcessTempleScriptureFile START', [
                'id' => $this->templeScriptureId,
                'fileType' => $this->fileType,
                'tempPath' => $this->tempPath,
                'oldPath' => $this->oldPath,
            ]);

            $templeScripture = TempleScripture::findOrFail($this->templeScriptureId);
            $disk = Storage::disk('public');

            if (! $disk->exists($this->tempPath)) {
                Log::warning("Temp scripture document file not found, maybe already processed: {$this->tempPath}");

                return;
            }

            $ext = strtolower(pathinfo($this->tempPath, PATHINFO_EXTENSION)) ?: $this->fileType;
            $filename = Str::random(40).'.'.$ext;
            $targetDir = 'temple-scripture/documents';
            if (! $disk->exists($targetDir)) {
                $disk->makeDirectory($targetDir);
            }
            $finalDiskPath = $targetDir.'/'.$filename;
            $dbPath = 'storage/'.$finalDiskPath;

            $fileSize = $disk->size($this->tempPath);
            $pageCount = $this->fileType === 'pdf'
                ? $this->detectPdfPageCount($disk->path($this->tempPath))
                : null;

            $disk->move($this->tempPath, $finalDiskPath);

            $updateData = [];
            if ($this->fileType === 'pdf') {
                $updateData['pdf_url'] = $dbPath;
                $updateData['pdf_file_size'] = $fileSize;
                $updateData['pdf_page_count'] = $pageCount;
            } else {
                $updateData['epub_url'] = $dbPath;
            }

            $templeScripture->update($updateData);

            try {
                $mimeType = $this->fileType === 'pdf' ? 'application/pdf' : 'application/epub+zip';
                $collectionName = $this->fileType === 'pdf' ? 'pdf_url' : 'epub_url';

                $media = TempleMedia::create([
                    'disk' => 'public',
                    'path' => $finalDiskPath,
                    'url' => $dbPath,
                    'file_name' => $filename,
                    'original_name' => basename($this->tempPath),
                    'mime_type' => $mimeType,
                    'extension' => $ext,
                    'size' => $fileSize,
                    'title' => $templeScripture->title,
                    'is_public' => true,
                    'created_by' => $templeScripture->created_by ?? 1,
                    'updated_by' => $templeScripture->updated_by ?? 1,
                ]);

                TempleModelHasMedia::updateOrCreate(
                    [
                        'model_type' => TempleScripture::class,
                        'model_id' => $templeScripture->id,
                        'collection_name' => $collectionName,
                    ],
                    [
                        'media_id' => $media->id,
                        'name' => strtoupper($this->fileType).' kinh sách: '.$templeScripture->title,
                        'order_column' => 1,
                    ]
                );
            } catch (\Throwable $mediaEx) {
                Log::warning('Could not record temple_media entry for file: '.$mediaEx->getMessage());
            }

            if ($this->oldPath) {
                $relativeOldPath = ltrim(str_replace('storage/', '', $this->oldPath), '/');
                if ($relativeOldPath && $disk->exists($relativeOldPath)) {
                    $disk->delete($relativeOldPath);
                }
            }

            Log::info("ProcessTempleScriptureFile SUCCESS for ID: {$this->templeScriptureId}");

        } catch (\Throwable $e) {
            Log::error('ProcessTempleScriptureFile FAILED', [
                'id' => $this->templeScriptureId,
                'fileType' => $this->fileType,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function detectPdfPageCount(string $filePath): ?int
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return null;
        }

        $content = @file_get_contents($filePath);
        if (! is_string($content) || $content === '') {
            return null;
        }

        if (preg_match_all('/\/Type\s*\/Page\b/', $content, $matches) && count($matches[0]) > 0) {
            return count($matches[0]);
        }

        if (preg_match('/\/Count\s+(\d+)/', $content, $match) && (int) $match[1] > 0) {
            return (int) $match[1];
        }

        return null;
    }
}
