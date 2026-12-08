<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Modules\Admin\Presentation\Http\Requests\DharmaVoice\DharmaVoiceRequest;
use App\Support\MediaStorage;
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

        $data['media_url'] = $this->resolveMediaFile(
            $request,
            $data,
            $existingMediaUrl
        );

        $data['thumbnail'] = $this->resolveThumbnail(
            $request,
            $data,
            $existingThumbnail
        );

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

            $path = $uploaded->store('dharma-voices/media', 'public');

            return self::STORAGE_PREFIX.$path;
        }

        if (! empty($data['remove_media_file'])) {
            return isset($data['media_url']) && is_string($data['media_url']) ? $data['media_url'] : null;
        }

        if (! empty($data['media_url']) && is_string($data['media_url'])) {
            return $data['media_url'];
        }

        return $existingMediaUrl;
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

            $path = MediaStorage::store($uploaded, 'dharma-voices');

            return self::STORAGE_PREFIX.$path;
        }

        if (! empty($data['remove_thumbnail'])) {
            return null;
        }

        return $existingThumbnail;
    }

    private function isSameStoredFile(UploadedFile $uploaded, ?string $existingPath): bool
    {
        if (empty($existingPath) || ! str_starts_with($existingPath, self::STORAGE_PREFIX)) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $existingPath), '/');
        $diskPath = Storage::disk('public')->path($cleanPath);

        if (! file_exists($diskPath)) {
            return false;
        }

        return md5_file($uploaded->getRealPath()) === md5_file($diskPath);
    }
}
