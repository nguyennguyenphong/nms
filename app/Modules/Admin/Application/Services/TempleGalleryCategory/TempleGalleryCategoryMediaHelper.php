<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use App\Modules\Admin\Presentation\Http\Requests\TempleGalleryCategory\TempleGalleryCategoryRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TempleGalleryCategoryMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'danh-muc-thu-vien-anh',
        'name' => 'Danh mục thư viện ảnh',
        'path' => 'temple-gallery-categories',
        'description' => 'Thư mục chứa ảnh bìa danh mục thư viện ảnh',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(TempleGalleryCategoryRequest $request): array
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $stored = $this->uploadService->store($request->file('cover_image'), 'image', 'temple-gallery-categories', ImageUploadProcessor::PRESET_THUMBNAIL);
            $data['cover_image'] = self::STORAGE_PREFIX.$stored['path'];
        } elseif (! $this->isValidStoredPath($data['cover_image'] ?? null)) {
            unset($data['cover_image']);
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdatePayload(
        TempleGalleryCategoryRequest $request,
        ?string $existingCoverImage,
    ): array {
        $data = $request->validated();
        $resolvedPath = $existingCoverImage;

        if ($request->hasFile('cover_image')) {
            $uploaded = $request->file('cover_image');
            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingCoverImage))) {
                $stored = $this->uploadService->store($uploaded, 'image', 'temple-gallery-categories', ImageUploadProcessor::PRESET_THUMBNAIL);
                $resolvedPath = self::STORAGE_PREFIX.$stored['path'];
            }
        } elseif ($data['remove_cover_image'] ?? false) {
            $resolvedPath = null;
        }

        $data['cover_image'] = $resolvedPath;

        return $data;
    }

    public function determineCoverImage(?string $existingPath, ?string $newPath, bool $shouldRemove): ?string
    {
        if ($shouldRemove) {
            return null;
        }

        if ($newPath !== null && $this->isValidStoredPath($newPath)) {
            return $newPath;
        }

        return $existingPath;
    }

    public function deleteReplacedCoverImage(?string $existingPath, ?string $finalPath): void
    {
        if ($existingPath && $existingPath !== $finalPath) {
            $this->deletePublicStorageFile($existingPath);
        }
    }

    public function cleanupOrphanedUpload(?string $uploadedPath, ?string $existingPath = null): void
    {
        if ($uploadedPath && $uploadedPath !== $existingPath) {
            $this->deletePublicStorageFile($uploadedPath);
        }
    }

    public function dispatchSync(
        int $categoryId,
        ?string $coverImage,
        ?int $actorId,
        ?string $name,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: TempleGalleryCategoryModel::class,
            modelId: $categoryId,
            collections: [
                'cover_image' => $coverImage ? [$coverImage] : [],
            ],
            folderConfig: self::MEDIA_FOLDER_CONFIG,
            actorId: $actorId,
            labelPrefix: $name,
        );
    }

    private function isSameFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        if (empty($existingPath)) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $existingPath), '/');
        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath)
            && md5_file($uploaded->getRealPath()) === md5_file($diskPath);
    }

    private function isValidStoredPath(mixed $path): bool
    {
        return is_string($path)
            && $path !== ''
            && str_starts_with($path, self::STORAGE_PREFIX)
            && ! str_contains($path, '..');
    }

    private function deletePublicStorageFile(?string $path): void
    {
        if (! $this->isValidStoredPath($path)) {
            return;
        }

        $cleanPath = ltrim(substr((string) $path, strlen(self::STORAGE_PREFIX)), '/');
        Storage::disk('public')->delete($cleanPath);
    }
}
