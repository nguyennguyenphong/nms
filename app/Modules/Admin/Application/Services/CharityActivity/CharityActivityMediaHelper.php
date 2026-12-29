<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Models\CharityActivity as CharityActivityModel;
use App\Models\TempleModelHasMedia;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use App\Modules\Admin\Presentation\Http\Requests\CharityActivity\CharityActivityRequest;
use App\Modules\Common\Infrastructure\Support\Media\HtmlMediaExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CharityActivityMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'hoat-dong-thien-nguyen',
        'name' => 'Hoạt động thiện nguyện',
        'path' => 'charity-activities',
        'description' => 'Thư mục chứa media của hoạt động thiện nguyện',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly HtmlMediaExtractor $htmlMediaExtractor,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(CharityActivityRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $preset = $field === 'banner'
                    ? ImageUploadProcessor::PRESET_BANNER
                    : ImageUploadProcessor::PRESET_THUMBNAIL;
                $stored = $this->uploadService->store($request->file($field), 'image', 'charity-activities', $preset);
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
        CharityActivityRequest $request,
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

    public function detachCollection(int $activityId, string $collection): void
    {
        TempleModelHasMedia::where('model_type', CharityActivityModel::class)
            ->where('model_id', $activityId)
            ->where('collection_name', $collection)
            ->delete();
    }

    public function dispatchSync(
        int $activityId,
        ?string $thumbnail,
        ?string $banner,
        ?string $content,
        ?int $actorId,
        ?string $title,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: CharityActivityModel::class,
            modelId: $activityId,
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
        CharityActivityRequest $request,
        array $data,
        string $field,
        string $removeKey,
        ?string $existingPath
    ): ?string {
        $resolvedPath = $existingPath;

        if ($request->hasFile($field)) {
            $uploaded = $request->file($field);

            if (! ($uploaded instanceof UploadedFile && $this->isSameFile($uploaded, $existingPath))) {
                $preset = $field === 'banner'
                    ? ImageUploadProcessor::PRESET_BANNER
                    : ImageUploadProcessor::PRESET_THUMBNAIL;
                $stored = $this->uploadService->store($uploaded, 'image', 'charity-activities', $preset);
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
