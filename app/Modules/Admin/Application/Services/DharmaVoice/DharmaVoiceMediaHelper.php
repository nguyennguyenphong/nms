<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Modules\Admin\Presentation\Http\Requests\DharmaVoice\DharmaVoiceRequest;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DharmaVoiceMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(DharmaVoiceRequest $request): array
    {
        $data = $request->validated();

        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('dharma-voices/media', 'public');
            $data['media_url'] = self::STORAGE_PREFIX.$path;
        }

        if ($request->hasFile('thumbnail')) {
            $path = MediaStorage::store($request->file('thumbnail'), 'dharma-voices');
            $data['thumbnail'] = self::STORAGE_PREFIX.$path;
        } elseif (! isset($data['thumbnail']) || ! is_string($data['thumbnail']) || str_starts_with($data['thumbnail'], '{')) {
            unset($data['thumbnail']);
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdatePayload(
        DharmaVoiceRequest $request,
        ?string $existingMediaUrl,
        ?string $existingThumbnail,
    ): array {
        $data = $request->validated();

        $data['media_url'] = $this->resolveMediaFile($request, $data, $existingMediaUrl);
        $data['thumbnail'] = $this->resolveThumbnail($request, $data, $existingThumbnail);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveMediaFile(
        DharmaVoiceRequest $request,
        array $data,
        ?string $existingMediaUrl,
    ): ?string {
        if ($request->hasFile('media_file')) {
            $uploaded = $request->file('media_file');
            if ($this->isSameStoredFile($uploaded, $existingMediaUrl)) {
                return $existingMediaUrl;
            }

            $this->deletePublicStorageFile($existingMediaUrl);

            return self::STORAGE_PREFIX.$uploaded->store('dharma-voices/media', 'public');
        }

        if (! empty($data['remove_media_file'])) {
            $this->deletePublicStorageFile($existingMediaUrl);
            $resolved = $this->normalizeNonEmptyString($data['media_url'] ?? null);
        } else {
            $incomingUrl = $this->normalizeNonEmptyString($data['media_url'] ?? null);
            if ($incomingUrl !== null && $incomingUrl !== $existingMediaUrl) {
                $this->deletePublicStorageFile($existingMediaUrl);
            }
            $resolved = $incomingUrl ?? $existingMediaUrl;
        }

        return $resolved;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveThumbnail(
        DharmaVoiceRequest $request,
        array $data,
        ?string $existingThumbnail,
    ): ?string {
        if ($request->hasFile('thumbnail')) {
            $uploaded = $request->file('thumbnail');
            if ($this->isSameStoredFile($uploaded, $existingThumbnail)) {
                return $existingThumbnail;
            }

            $this->deletePublicStorageFile($existingThumbnail);

            return self::STORAGE_PREFIX.MediaStorage::store($uploaded, 'dharma-voices');
        }

        if (! empty($data['remove_thumbnail'])) {
            $this->deletePublicStorageFile($existingThumbnail);
            $existingThumbnail = null;
        }

        return $existingThumbnail;
    }

    private function isSameStoredFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        $cleanPath = $this->extractPublicDiskPath($existingPath);
        if ($cleanPath === null) {
            return false;
        }

        $diskPath = Storage::disk('public')->path($cleanPath);

        return file_exists($diskPath) && md5_file($uploaded->getRealPath()) === md5_file($diskPath);
    }

    private function deletePublicStorageFile(?string $path): void
    {
        $cleanPath = $this->extractPublicDiskPath($path);
        if ($cleanPath === null) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($cleanPath)) {
            $disk->delete($cleanPath);
        }
    }

    private function extractPublicDiskPath(?string $path): ?string
    {
        if (! is_string($path) || ! str_starts_with($path, self::STORAGE_PREFIX)) {
            return null;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        return $cleanPath;
    }

    private function normalizeNonEmptyString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
