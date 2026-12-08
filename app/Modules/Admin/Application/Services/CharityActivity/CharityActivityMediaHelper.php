<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Models\CharityActivity as CharityActivityModel;
use App\Models\TempleModelHasMedia;
use App\Modules\Admin\Infrastructure\Jobs\ProcessCharityActivityImage;
use App\Modules\Admin\Presentation\Http\Requests\CharityActivity\CharityActivityRequest;
use App\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CharityActivityMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    private const MEDIA_DIRECTORY = 'charity-activities';

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(CharityActivityRequest $request): array
    {
        $data = $request->validated();

        foreach (['thumbnail', 'banner'] as $field) {
            if ($request->hasFile($field)) {
                $path = MediaStorage::store($request->file($field), self::MEDIA_DIRECTORY);
                $data[$field] = self::STORAGE_PREFIX.$path;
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

        $this->resolveUpdateField($request, $data, 'thumbnail', 'remove_thumbnail', $existingThumbnail);
        $this->resolveUpdateField($request, $data, 'banner', 'remove_banner', $existingBanner);

        return $data;
    }

    public function resolveMediaField(
        int $activityId,
        string $collection,
        ?string $existingPath,
        ?string $newPath,
        bool $shouldRemove,
    ): ?string {
        if ($shouldRemove) {
            $this->deletePublicStorageFile($existingPath);
            TempleModelHasMedia::where('model_type', CharityActivityModel::class)
                ->where('model_id', $activityId)
                ->where('collection_name', $collection)
                ->delete();

            return null;
        }

        return $newPath ?? $existingPath;
    }

    public function dispatchImageProcessing(
        int $activityId,
        string $collection,
        ?string $path,
        ?string $oldPath = null,
    ): void {
        if (! $path) {
            return;
        }

        if (str_contains($path, 'temp') || ! str_starts_with($path, self::STORAGE_PREFIX.self::MEDIA_DIRECTORY.'/')) {
            ProcessCharityActivityImage::dispatchSync(
                tempPath: $path,
                charityActivityId: $activityId,
                collection: $collection,
                oldPath: $oldPath,
            );
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveUpdateField(
        CharityActivityRequest $request,
        array &$data,
        string $field,
        string $removeField,
        ?string $existingPath,
    ): void {
        if ($request->hasFile($field)) {
            $uploadedFile = $request->file($field);
            if ($uploadedFile instanceof UploadedFile && $this->isSameStoredFile($uploadedFile, $existingPath)) {
                $data[$field] = $existingPath;

                return;
            }

            if ($uploadedFile instanceof UploadedFile) {
                $path = MediaStorage::store($uploadedFile, self::MEDIA_DIRECTORY);
                $data[$field] = self::STORAGE_PREFIX.$path;
            }

            return;
        }

        if (! empty($data[$removeField])) {
            $data[$field] = null;

            return;
        }

        if ($existingPath) {
            $data[$field] = $existingPath;

            return;
        }

        unset($data[$field]);
    }

    private function isSameStoredFile(UploadedFile $uploadedFile, ?string $existingPath): bool
    {
        if (empty($existingPath)) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $existingPath), '/');
        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath) && md5_file($uploadedFile->getRealPath()) === md5_file($diskPath);
    }

    private function deletePublicStorageFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $path), '/');
        Storage::disk('public')->delete($cleanPath);
    }
}
