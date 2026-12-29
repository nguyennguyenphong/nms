<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RichEditor;

use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Domain\Exceptions\MediaStorageException;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use App\Modules\Common\Infrastructure\Support\MediaNameGenerator;
use finfo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Unified media upload service for all media types (image, document, video, audio).
 *
 * - Naming: Str::random(40).<ext> (extension derived from validated real MIME).
 * - Folder structure: Y/m/d/.
 * - Images: validated, EXIF-stripped, resized & optimized via ImageUploadProcessor.
 * - Tracking: registered in media_folders and temple_media (including conversions JSON).
 */
class RichEditorUploadService
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const RICH_EDITOR_FOLDER = [
        'slug' => 'rich-editor-media',
        'name' => 'Rich Editor Media',
        'path' => 'rich-editor',
        'description' => 'Media tải lên từ trình soạn thảo nội dung',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly ImageUploadProcessor $imageProcessor,
    ) {}

    /**
     * Store an uploaded media file securely on the public disk.
     *
     * @return array{
     *     url: string,
     *     path: string,
     *     name: string,
     *     size: int,
     *     mime_type: string,
     *     kind: string,
     *     width?: int,
     *     height?: int,
     *     conversions?: array<string, array{path: string, url: string, width: int, height: int, size: int}>
     * }
     */
    public function store(
        UploadedFile $file,
        string $kind = 'image',
        ?string $context = null,
        ?string $preset = null,
    ): array {
        $actorId = Auth::id();
        $folderConfig = $this->resolveFolderConfig($context);

        if ($kind === 'image') {
            $processed = $this->imageProcessor->processAndStore(
                file: $file,
                preset: $preset ?? ImageUploadProcessor::PRESET_ARTICLE,
                diskName: 'public',
            );

            $this->mediaSyncService->registerUploadedMedia(
                relativePath: $processed['path'],
                folderConfig: $folderConfig,
                actorId: $actorId !== null ? (int) $actorId : null,
                originalName: $processed['original_name'],
                conversions: $processed['conversions'],
                isOptimized: $processed['is_optimized'],
            );

            return [
                'url' => $processed['url'],
                'path' => $processed['path'],
                'name' => $processed['original_name'],
                'size' => $processed['size'],
                'mime_type' => $processed['mime_type'],
                'kind' => $kind,
                'width' => $processed['width'],
                'height' => $processed['height'],
                'conversions' => $processed['conversions'],
            ];
        }

        // Non-image media (document, video, audio): strict real MIME validation + Y/m/d + Str::random(40).<ext>
        $validated = $this->validateNonImageFile($file, $kind);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $directory = now()->format('Y/m/d');
        $filename = MediaNameGenerator::generate('public', $directory, $validated['extension']);

        $storedPath = $disk->putFileAs($directory, $file, $filename);

        if (! is_string($storedPath) || $storedPath === '') {
            throw MediaStorageException::failedToStore($directory.'/'.$filename);
        }

        $safeOriginalName = ImageUploadProcessor::sanitizeOriginalName($file->getClientOriginalName());

        $this->mediaSyncService->registerUploadedMedia(
            relativePath: $storedPath,
            folderConfig: $folderConfig,
            actorId: $actorId !== null ? (int) $actorId : null,
            originalName: $safeOriginalName,
        );

        return [
            'url' => $disk->url($storedPath),
            'path' => $storedPath,
            'name' => $safeOriginalName,
            'size' => (int) ($file->getSize() ?: 0),
            'mime_type' => $validated['mime_type'],
            'kind' => $kind,
        ];
    }

    /**
     * Strict real-MIME to safe extension whitelist for non-image uploads.
     * Never trust client-supplied extensions.
     *
     * @var array<string, string>
     */
    private const MIME_EXTENSION_MAP = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'video/mp4' => 'mp4',
        'video/quicktime' => 'mov',
        'video/webm' => 'webm',
        'video/ogg' => 'ogg',
        'audio/mpeg' => 'mp3',
        'audio/mp3' => 'mp3',
        'audio/wav' => 'wav',
        'audio/x-wav' => 'wav',
        'audio/ogg' => 'ogg',
        'audio/mp4' => 'm4a',
        'audio/aac' => 'aac',
        'audio/webm' => 'webm',
    ];

    /**
     * Validate non-image uploads strictly via real MIME type and configured max size.
     *
     * @return array{mime_type: string, extension: string}
     */
    private function validateNonImageFile(UploadedFile $file, string $kind): array
    {
        if (! $file->isValid()) {
            throw MediaStorageException::invalidUpload('Invalid or corrupted uploaded file.');
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw MediaStorageException::invalidUpload('Uploaded file path is unreadable.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $realMime = strtolower((string) $finfo->file($realPath));

        $configKey = in_array($kind, ['document', 'video', 'audio'], true) ? $kind : 'document';
        $allowedMimes = config("media.{$configKey}.mime_types", []);
        if (is_array($allowedMimes) && $allowedMimes !== [] && ! in_array($realMime, $allowedMimes, true)) {
            throw MediaStorageException::invalidUpload("Disallowed {$configKey} MIME type: {$realMime}.");
        }

        $extension = self::MIME_EXTENSION_MAP[$realMime] ?? null;
        if ($extension === null) {
            throw MediaStorageException::invalidUpload("Unsupported file MIME type: {$realMime}.");
        }

        $maxKb = (int) config("media.{$configKey}.max_size", 20480);
        $sizeBytes = (int) ($file->getSize() ?: filesize($realPath));
        if ($sizeBytes <= 0 || $sizeBytes > ($maxKb * 1024)) {
            throw MediaStorageException::invalidUpload("File size exceeds allowed limit of {$maxKb} KB.");
        }

        return [
            'mime_type' => $realMime,
            'extension' => $extension,
        ];
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    private function resolveFolderConfig(?string $context): array
    {
        if (! is_string($context) || trim($context) === '') {
            return self::RICH_EDITOR_FOLDER;
        }

        $slug = Str::slug($context);
        if ($slug === '') {
            return self::RICH_EDITOR_FOLDER;
        }

        return [
            'slug' => 'rich-editor-'.$slug,
            'name' => 'Rich Editor ('.$slug.')',
            'path' => 'rich-editor/'.$slug,
            'description' => 'Media tải lên từ trình soạn thảo ('.$slug.')',
        ];
    }
}
