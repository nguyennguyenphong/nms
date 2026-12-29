<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Media;

use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\HtmlMediaExtractor;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Shared media upload, deduplication, cleanup, and polymorphic sync helper
 * for content modules (TempleEvent, TempleNews, CharityActivity).
 */
abstract class AbstractContentMediaHelper
{
    protected const STORAGE_PREFIX = 'storage/';

    public function __construct(
        protected readonly ModelMediaSyncService $mediaSyncService,
        protected readonly HtmlMediaExtractor $htmlMediaExtractor,
        protected readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return class-string
     */
    abstract protected function modelClass(): string;

    abstract protected function uploadContext(): string;

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    abstract protected function folderConfig(): array;

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(FormRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $stored = $this->uploadService->store(
                    $request->file($field),
                    'image',
                    $this->uploadContext(),
                    $this->resolvePresetForField($field),
                );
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
        FormRequest $request,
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
        int $modelId,
        ?string $thumbnail,
        ?string $banner,
        ?string $content,
        ?int $actorId,
        ?string $title,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: $this->modelClass(),
            modelId: $modelId,
            collections: [
                'thumbnail' => $thumbnail ? [$thumbnail] : [],
                'banner' => $banner ? [$banner] : [],
                'content_media' => $this->htmlMediaExtractor->extractPublicPaths($content),
            ],
            folderConfig: $this->folderConfig(),
            actorId: $actorId,
            labelPrefix: $title,
        );
    }

    protected function resolvePresetForField(string $field): string
    {
        return match ($field) {
            'thumbnail' => ImageUploadProcessor::PRESET_THUMBNAIL,
            'banner', 'background_image' => ImageUploadProcessor::PRESET_BANNER,
            'avatar', 'logo' => ImageUploadProcessor::PRESET_AVATAR,
            'og_image' => ImageUploadProcessor::PRESET_OG,
            default => ImageUploadProcessor::PRESET_ARTICLE,
        };
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function resolveUploadedField(
        FormRequest $request,
        array $data,
        string $field,
        string $removeKey,
        ?string $existingPath
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath))) {
                $stored = $this->uploadService->store(
                    $uploaded,
                    'image',
                    $this->uploadContext(),
                    $this->resolvePresetForField($field),
                );
                $resolvedPath = self::STORAGE_PREFIX.$stored['path'];
            }
        } elseif ($data[$removeKey] ?? false) {
            $resolvedPath = null;
        }

        return $resolvedPath;
    }

    protected function isSameFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        if (empty($existingPath)) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $existingPath), '/');
        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath)
            && md5_file($uploaded->getRealPath()) === md5_file($diskPath);
    }

    protected function deletePublicStorageFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $path), '/');
        Storage::disk('public')->delete($cleanPath);
    }
}
