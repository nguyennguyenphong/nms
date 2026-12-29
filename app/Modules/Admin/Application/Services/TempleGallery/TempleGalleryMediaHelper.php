<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGallery;

use App\Models\TempleGallery as TempleGalleryModel;
use App\Models\TempleMedia;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use App\Modules\Admin\Presentation\Http\Requests\TempleGallery\TempleGalleryRequest;
use App\Modules\Common\Infrastructure\Support\Media\HtmlMediaExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TempleGalleryMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'thu-vien-anh',
        'name' => 'Thư viện ảnh',
        'path' => 'temple-galleries',
        'description' => 'Thư mục chứa media của thư viện ảnh chùa',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly HtmlMediaExtractor $htmlMediaExtractor,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(TempleGalleryRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $preset = $field === 'banner'
                    ? ImageUploadProcessor::PRESET_BANNER
                    : ImageUploadProcessor::PRESET_THUMBNAIL;
                $stored = $this->uploadService->store($request->file($field), 'image', 'temple-galleries', $preset);
                $data[$field] = self::STORAGE_PREFIX.$stored['path'];
            } elseif (! $this->isValidStoredPath($data[$field] ?? null)) {
                unset($data[$field]);
            }
        }

        $data['photos'] = $request->file('photos', []);
        $data['videos'] = $request->file('videos', []);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdatePayload(
        TempleGalleryRequest $request,
        ?string $existingThumbnail,
        ?string $existingBanner,
    ): array {
        $data = $request->validated();

        $data['thumbnail'] = $this->resolveUploadedField(
            $request,
            $data,
            'thumbnail',
            'remove_thumbnail',
            $existingThumbnail,
        );
        $data['banner'] = $this->resolveUploadedField(
            $request,
            $data,
            'banner',
            'remove_banner',
            $existingBanner,
        );
        $data['photos'] = $request->file('photos', []);
        $data['videos'] = $request->file('videos', []);

        return $data;
    }

    public function storeGalleryItemFile(UploadedFile $file, string $mediaType): string
    {
        $type = $mediaType === 'video' ? 'video' : 'image';
        $preset = $type === 'image' ? ImageUploadProcessor::PRESET_ARTICLE : null;
        $stored = $this->uploadService->store($file, $type, 'temple-galleries', $preset);

        return self::STORAGE_PREFIX.$stored['path'];
    }

    public function determineMediaField(?string $existingPath, ?string $newPath, bool $shouldRemove): ?string
    {
        if ($shouldRemove) {
            return null;
        }

        if ($newPath !== null && $this->isValidStoredPath($newPath)) {
            return $newPath;
        }

        return $existingPath;
    }

    public function deleteReplacedMedia(?string $existingPath, ?string $finalPath): void
    {
        if ($existingPath && $existingPath !== $finalPath) {
            $this->deletePublicStorageFile($existingPath);
        }
    }

    /**
     * Soft-delete TempleMedia records for media removed from a gallery (updating deleted_at)
     * when the file is no longer referenced by any active field/item of the gallery.
     *
     * @param  list<string|null>  $candidatePaths
     * @param  list<string|null>  $stillActivePaths
     */
    public function softDeleteRemovedMedia(array $candidatePaths, array $stillActivePaths, ?int $actorId = null): void
    {
        $activeSet = [];
        foreach ($stillActivePaths as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }
            $normalized = $this->htmlMediaExtractor->normalizeStoragePath($path);
            if ($normalized !== null) {
                $activeSet[$normalized] = true;
            }
        }

        $pathsToSoftDelete = [];
        foreach ($candidatePaths as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }
            $normalized = $this->htmlMediaExtractor->normalizeStoragePath($path);
            if ($normalized !== null && ! isset($activeSet[$normalized])) {
                $pathsToSoftDelete[] = $normalized;
            }
        }

        $pathsToSoftDelete = array_values(array_unique($pathsToSoftDelete));
        if ($pathsToSoftDelete === []) {
            return;
        }

        $query = TempleMedia::query()->whereIn('path', $pathsToSoftDelete);
        if ($actorId !== null) {
            $query->update(['updated_by' => $actorId]);
        }
        $query->delete();
    }

    /**
     * @return list<string>
     */
    public function extractContentPaths(?string $content): array
    {
        return $this->htmlMediaExtractor->extractPublicPaths($content);
    }

    /**
     * @param  list<string|null>  $paths
     */
    public function cleanupOrphanedUploads(array $paths): void
    {
        foreach ($paths as $path) {
            $this->deletePublicStorageFile($path);
        }
    }

    public function deletePublicStorageFile(?string $path): void
    {
        if (! $this->isValidStoredPath($path)) {
            return;
        }

        $cleanPath = ltrim(substr((string) $path, strlen(self::STORAGE_PREFIX)), '/');
        Storage::disk('public')->delete($cleanPath);
    }

    /**
     * @param  array{
     *     thumbnail?: ?string,
     *     banner?: ?string,
     *     content?: ?string,
     *     photos?: list<string>,
     *     videos?: list<string>
     * }  $media
     */
    public function dispatchSync(
        int $galleryId,
        array $media = [],
        ?int $actorId = null,
        ?string $title = null,
    ): void {
        $thumbnail = $media['thumbnail'] ?? null;
        $banner = $media['banner'] ?? null;
        $content = $media['content'] ?? null;

        $this->mediaSyncService->dispatchSync(
            modelType: TempleGalleryModel::class,
            modelId: $galleryId,
            collections: [
                'thumbnail' => $thumbnail ? [$thumbnail] : [],
                'banner' => $banner ? [$banner] : [],
                'content_media' => $this->htmlMediaExtractor->extractPublicPaths($content),
                'photos' => $media['photos'] ?? [],
                'videos' => $media['videos'] ?? [],
            ],
            folderConfig: self::MEDIA_FOLDER_CONFIG,
            actorId: $actorId,
            labelPrefix: $title,
        );
    }

    private function resolveUploadedField(
        TempleGalleryRequest $request,
        array $data,
        string $field,
        string $removeField,
        ?string $existingPath,
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath)) {
                $resolvedPath = $existingPath;
            } else {
                $preset = $field === 'banner'
                    ? ImageUploadProcessor::PRESET_BANNER
                    : ImageUploadProcessor::PRESET_THUMBNAIL;
                $stored = $this->uploadService->store($uploaded, 'image', 'temple-galleries', $preset);
                $resolvedPath = self::STORAGE_PREFIX.$stored['path'];
            }
        } elseif (! empty($data[$removeField])) {
            $resolvedPath = null;
        }

        return $resolvedPath;
    }

    private function isValidStoredPath(mixed $path): bool
    {
        return is_string($path)
            && $path !== ''
            && str_starts_with($path, self::STORAGE_PREFIX)
            && ! str_contains($path, '..');
    }

    private function isSameFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        if (! $this->isValidStoredPath($existingPath)) {
            return false;
        }

        $cleanPath = ltrim(substr((string) $existingPath, strlen(self::STORAGE_PREFIX)), '/');
        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath)
            && md5_file($uploaded->getRealPath()) === md5_file($diskPath);
    }
}
