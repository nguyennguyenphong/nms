<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Admin\Presentation\Http\Requests\TempleNews\TempleNewsRequest;
use App\Support\Media\HtmlMediaExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TempleNewsMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'tin-tuc-chua',
        'name' => 'Tin tức chùa',
        'path' => 'temple-news',
        'description' => 'Thư mục chứa media của tin tức chùa',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly HtmlMediaExtractor $htmlMediaExtractor,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(TempleNewsRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $stored = $this->uploadService->store($request->file($field), 'image', 'temple-news');
                $data[$field] = self::STORAGE_PREFIX.$stored['path'];
            } elseif (! isset($data[$field]) || ! is_string($data[$field]) || str_starts_with($data[$field], '{')) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdatePayload(
        TempleNewsRequest $request,
        ?string $existingThumbnail,
        ?string $existingBanner,
    ): array {
        $data = $request->validated();

        $data['thumbnail'] = $this->resolveUploadedField(
            $request,
            $data,
            'thumbnail',
            'remove_thumbnail',
            $existingThumbnail
        );
        $data['banner'] = $this->resolveUploadedField(
            $request,
            $data,
            'banner',
            'remove_banner',
            $existingBanner
        );

        return $data;
    }

    public function resolveMediaField(?string $existingPath, ?string $newPath, bool $shouldRemove): ?string
    {
        if ($shouldRemove) {
            $this->deletePublicStorageFile($existingPath);

            return null;
        }

        if ($newPath !== null) {
            if ($existingPath && $existingPath !== $newPath) {
                $this->deletePublicStorageFile($existingPath);
            }

            return $newPath;
        }

        return $existingPath;
    }

    public function dispatchSync(
        int $newsId,
        ?string $thumbnail,
        ?string $banner,
        ?string $content,
        ?int $actorId,
        ?string $title,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: TempleNewsModel::class,
            modelId: $newsId,
            collections: [
                'thumbnail' => $thumbnail ? [$thumbnail] : [],
                'banner' => $banner ? [$banner] : [],
                'content_media' => $this->htmlMediaExtractor->extractPublicPaths($content),
            ],
            folderConfig: self::MEDIA_FOLDER_CONFIG,
            actorId: $actorId,
            labelPrefix: $title,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUploadedField(
        TempleNewsRequest $request,
        array $data,
        string $field,
        string $removeKey,
        ?string $existingPath
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath))) {
                $stored = $this->uploadService->store($uploaded, 'image', 'temple-news');
                $resolvedPath = self::STORAGE_PREFIX.$stored['path'];
            }
        } elseif ($data[$removeKey] ?? false) {
            $resolvedPath = null;
        }

        return $resolvedPath;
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

    private function deletePublicStorageFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $path), '/');
        Storage::disk('public')->delete($cleanPath);
    }
}
