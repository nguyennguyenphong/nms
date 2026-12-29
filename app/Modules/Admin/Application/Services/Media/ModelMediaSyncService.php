<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Media;

use App\Models\TempleMedia;
use App\Models\TempleMediaFolder;
use App\Models\TempleModelHasMedia;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Infrastructure\Jobs\SyncModelMediaJob;
use App\Modules\Common\Infrastructure\Support\Media\HtmlMediaExtractor;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class ModelMediaSyncService extends BaseService
{
    public function __construct(
        private readonly HtmlMediaExtractor $htmlMediaExtractor,
    ) {}

    /**
     * Dispatch asynchronous synchronization for a model's media collections.
     *
     * @param  array<string, list<string>>  $collections  Map of collection_name => list of storage paths
     * @param  array{slug: string, name: string, path: string, description?: string}  $folderConfig
     */
    public function dispatchSync(
        string $modelType,
        int $modelId,
        array $collections,
        array $folderConfig,
        ?int $actorId = null,
        ?string $labelPrefix = null,
    ): void {
        SyncModelMediaJob::dispatch(
            modelType: $modelType,
            modelId: $modelId,
            collections: $collections,
            folderConfig: $folderConfig,
            actorId: $actorId,
            labelPrefix: $labelPrefix,
        )->afterCommit();
    }

    /**
     * Synchronize media_folders, temple_media, and model_has_media for a model
     * while preserving all historical upload records (non-destructive).
     *
     * @param  array<string, list<string>>  $collections
     * @param  array{slug: string, name: string, path: string, description?: string}  $folderConfig
     */
    public function sync(
        string $modelType,
        int $modelId,
        array $collections,
        array $folderConfig,
        ?int $actorId = null,
        ?string $labelPrefix = null,
    ): void {
        $folder = $this->resolveFolder($folderConfig, $actorId);

        $this->transaction(function () use (
            $modelType,
            $modelId,
            $collections,
            $folder,
            $actorId,
            $labelPrefix
        ): void {
            foreach ($collections as $collectionName => $rawPaths) {
                $this->syncCollection(
                    $modelType,
                    $modelId,
                    (string) $collectionName,
                    is_array($rawPaths) ? $rawPaths : [],
                    (int) $folder->id,
                    $actorId,
                    $labelPrefix
                );
            }
        });
    }

    /**
     * @param  array<int, mixed>  $rawPaths
     */
    private function syncCollection(
        string $modelType,
        int $modelId,
        string $collectionName,
        array $rawPaths,
        int $folderId,
        ?int $actorId,
        ?string $labelPrefix,
    ): void {
        $normalizedPaths = $this->normalizeCollectionPaths($rawPaths);

        foreach ($normalizedPaths as $index => $relativePath) {
            $media = $this->upsertMediaRecord($relativePath, $folderId, $actorId, $labelPrefix);
            if ($media === null) {
                continue;
            }

            TempleModelHasMedia::query()->updateOrCreate(
                [
                    'model_type' => $modelType,
                    'model_id' => $modelId,
                    'collection_name' => $collectionName,
                    'media_id' => $media->id,
                ],
                [
                    'name' => $this->buildRelationName($labelPrefix, $collectionName, $media->file_name),
                    'order_column' => $index + 1,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]
            );
        }
    }

    /**
     * @param  array<int, mixed>  $rawPaths
     * @return array<int, string>
     */
    private function normalizeCollectionPaths(array $rawPaths): array
    {
        $normalizedPaths = [];

        foreach ($rawPaths as $rawPath) {
            $normalized = $this->htmlMediaExtractor->normalizeStoragePath($rawPath);
            if ($normalized !== null) {
                $normalizedPaths[] = $normalized;
            }
        }

        return array_values(array_unique($normalizedPaths));
    }

    /**
     * Record a standalone uploaded file (e.g. RichEditor upload) in media_folders and temple_media.
     *
     * @param  array{slug: string, name: string, path: string, description?: string}  $folderConfig
     * @param  array<string, array{path: string, url: string, width: int, height: int, size: int}>|null  $conversions
     */
    public function registerUploadedMedia(
        string $relativePath,
        array $folderConfig,
        ?int $actorId = null,
        ?string $originalName = null,
        ?string $title = null,
        string $disk = 'public',
        ?array $conversions = null,
        bool $isOptimized = false,
    ): ?TempleMedia {
        $normalized = $this->htmlMediaExtractor->normalizeStoragePath($relativePath);
        if ($normalized === null) {
            return null;
        }

        $folder = $this->resolveFolder($folderConfig, $actorId);

        return $this->upsertMediaRecord(
            relativePath: $normalized,
            folderId: $folder->id,
            actorId: $actorId,
            titlePrefix: $title,
            originalName: $originalName,
            disk: $disk,
            conversions: $conversions,
            isOptimized: $isOptimized,
        );
    }

    /**
     * @param  array{slug: string, name: string, path: string, description?: string}  $folderConfig
     */
    private function resolveFolder(array $folderConfig, ?int $actorId): TempleMediaFolder
    {
        return TempleMediaFolder::query()->firstOrCreate(
            ['slug' => $folderConfig['slug']],
            [
                'name' => $folderConfig['name'],
                'path' => trim($folderConfig['path'], '/'),
                'description' => $folderConfig['description'] ?? null,
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]
        );
    }

    /**
     * @param  array<string, array{path: string, url: string, width: int, height: int, size: int}>|null  $conversions
     */
    private function upsertMediaRecord(
        string $relativePath,
        int $folderId,
        ?int $actorId,
        ?string $titlePrefix = null,
        ?string $originalName = null,
        string $disk = 'public',
        ?array $conversions = null,
        bool $isOptimized = false,
    ): ?TempleMedia {
        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk($disk);
        $existing = TempleMedia::withTrashed()
            ->where('disk', $disk)
            ->where('path', $relativePath)
            ->first();

        if (! $storage->exists($relativePath)) {
            return $existing;
        }

        if ($existing?->trashed()) {
            $existing->restore();
        }

        $fileName = basename($relativePath);
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $mimeType = $storage->mimeType($relativePath) ?: 'application/octet-stream';
        $size = (int) $storage->size($relativePath);
        [$width, $height] = $this->extractImageDimensions($storage->path($relativePath), $mimeType);

        $attributes = [
            'folder_id' => $existing?->folder_id ?? $folderId,
            'url' => 'storage/'.$relativePath,
            'file_name' => $fileName,
            'original_name' => $originalName ?? $existing?->original_name ?? $fileName,
            'mime_type' => $mimeType,
            'extension' => $extension,
            'size' => $size,
            'width' => $width,
            'height' => $height,
            'title' => $existing?->title ?? ($titlePrefix ? "{$titlePrefix} ({$fileName})" : $fileName),
            'is_public' => true,
            'created_by' => $existing?->created_by ?? $actorId,
            'updated_by' => $actorId,
        ];

        if ($conversions !== null) {
            $attributes['conversions'] = $conversions;
        }

        if ($isOptimized) {
            $attributes['is_optimized'] = true;
        }

        return TempleMedia::query()->updateOrCreate(
            [
                'disk' => $disk,
                'path' => $relativePath,
            ],
            $attributes
        );
    }

    /**
     * @return array{0: int|null, 1: int|null}
     */
    private function extractImageDimensions(string $absolutePath, string $mimeType): array
    {
        if (! str_starts_with($mimeType, 'image/') || ! is_file($absolutePath)) {
            return [null, null];
        }

        $info = @getimagesize($absolutePath);
        if (! is_array($info)) {
            return [null, null];
        }

        return [(int) $info[0], (int) $info[1]];
    }

    private function buildRelationName(?string $prefix, string $collectionName, string $fileName): string
    {
        $base = $prefix ? "{$prefix} - {$collectionName}: {$fileName}" : "{$collectionName}: {$fileName}";

        return mb_substr($base, 0, 255);
    }
}
