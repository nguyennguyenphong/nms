<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Support\Media;

use App\Modules\Admin\Domain\Exceptions\MediaStorageException;
use App\Modules\Common\Infrastructure\Support\MediaNameGenerator;
use finfo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Single unified, security-hardened image validation, resize, optimization,
 * and storage processor.
 *
 * Pipeline:
 * 1. Strict binary & MIME validation (finfo + getimagesize + pixel cap).
 * 2. Safe decode & EXIF auto-orientation (re-encoding strips EXIF/metadata).
 * 3. Preset resize (thumbnail, banner, avatar, article, og) + responsive variants.
 * 4. Adaptive quality compression targeting configured KB range.
 * 5. Rename to Str::random(40).<ext> and store under Y/m/d/.
 */
class ImageUploadProcessor
{
    public const PRESET_THUMBNAIL = 'thumbnail';

    public const PRESET_BANNER = 'banner';

    public const PRESET_AVATAR = 'avatar';

    public const PRESET_ARTICLE = 'article';

    public const PRESET_OG = 'og';

    private readonly ImageManager $manager;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager ?? new ImageManager(new Driver);
    }

    /**
     * Enforce maximum file count configured in config/media.php for any media kind.
     */
    public function validateFileCount(int $count, string $kind = 'image'): void
    {
        $configKey = in_array($kind, ['image', 'avatar', 'document', 'video', 'audio'], true)
            ? $kind
            : 'image';
        $maxFiles = (int) config("media.{$configKey}.max_files", 15);

        if ($count > $maxFiles) {
            throw MediaStorageException::invalidUpload(
                "Number of uploaded {$configKey} files ({$count}) exceeds the maximum limit of {$maxFiles}."
            );
        }
    }

    /**
     * Validate, resize, optimize, and store an uploaded image with optional variants.
     *
     * @return array{
     *     path: string,
     *     url: string,
     *     file_name: string,
     *     original_name: string,
     *     mime_type: string,
     *     extension: string,
     *     size: int,
     *     width: int,
     *     height: int,
     *     conversions: array<string, array{path: string, url: string, width: int, height: int, size: int}>,
     *     is_optimized: bool
     * }
     */
    public function processAndStore(
        UploadedFile $file,
        string $preset = self::PRESET_ARTICLE,
        string $diskName = 'public',
    ): array {
        $realPath = $this->validateImageFile($file, $preset);

        return $this->processAndStoreFromPath(
            absolutePath: $realPath,
            preset: $preset,
            originalName: $file->getClientOriginalName(),
            diskName: $diskName,
        );
    }

    /**
     * Process an already-staged local image file (e.g. from a queued job) using the
     * exact same security validation, resize, optimization, naming, and Y/m/d rules.
     *
     * @return array{
     *     path: string,
     *     url: string,
     *     file_name: string,
     *     original_name: string,
     *     mime_type: string,
     *     extension: string,
     *     size: int,
     *     width: int,
     *     height: int,
     *     conversions: array<string, array{path: string, url: string, width: int, height: int, size: int}>,
     *     is_optimized: bool
     * }
     */
    public function processAndStoreFromPath(
        string $absolutePath,
        string $preset = self::PRESET_ARTICLE,
        ?string $originalName = null,
        string $diskName = 'public',
    ): array {
        $realPath = $this->validateLocalImagePath($absolutePath, $preset);
        $presetConfig = $this->resolvePreset($preset);
        $outputFormat = $this->resolveOutputFormat();
        $dateDirectory = now()->format('Y/m/d');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        // Process and store primary image
        $primaryImage = $this->manager->read($realPath)->orient();
        $this->applyResize(
            image: $primaryImage,
            mode: (string) ($presetConfig['mode'] ?? 'scale_down'),
            width: isset($presetConfig['width']) ? (int) $presetConfig['width'] : null,
            height: isset($presetConfig['height']) ? (int) $presetConfig['height'] : null,
        );

        $encodedPrimary = $this->encodeToTargetSize(
            image: $primaryImage,
            format: $outputFormat,
            targetMaxBytes: ((int) ($presetConfig['target_max_kb'] ?? 300)) * 1024,
        );

        $primaryFileName = MediaNameGenerator::generate($diskName, $dateDirectory, $outputFormat);
        $primaryPath = $dateDirectory.'/'.$primaryFileName;

        if (! $disk->put($primaryPath, $encodedPrimary)) {
            throw MediaStorageException::failedToStore($primaryPath);
        }

        // Generate responsive variants (conversions)
        $conversions = [];
        $variants = is_array($presetConfig['variants'] ?? null) ? $presetConfig['variants'] : [];

        foreach ($variants as $variantName => $variantConfig) {
            if (! is_array($variantConfig)) {
                continue;
            }

            $variantImage = $this->manager->read($realPath)->orient();
            $this->applyResize(
                image: $variantImage,
                mode: (string) ($variantConfig['mode'] ?? 'cover'),
                width: isset($variantConfig['width']) ? (int) $variantConfig['width'] : null,
                height: isset($variantConfig['height']) ? (int) $variantConfig['height'] : null,
            );

            $encodedVariant = $this->encodeToTargetSize(
                image: $variantImage,
                format: $outputFormat,
                targetMaxBytes: ((int) ($variantConfig['target_max_kb'] ?? 150)) * 1024,
            );

            $variantFileName = MediaNameGenerator::generate($diskName, $dateDirectory, $outputFormat);
            $variantPath = $dateDirectory.'/'.$variantFileName;

            if (! $disk->put($variantPath, $encodedVariant)) {
                throw MediaStorageException::failedToStore($variantPath);
            }

            $conversions[(string) $variantName] = [
                'path' => $variantPath,
                'url' => 'storage/'.$variantPath,
                'width' => $variantImage->width(),
                'height' => $variantImage->height(),
                'size' => strlen($encodedVariant),
            ];
        }

        $outputMime = $outputFormat === 'webp' ? 'image/webp' : 'image/jpeg';
        $safeOriginalName = self::sanitizeOriginalName($originalName ?? basename($realPath));

        return [
            'path' => $primaryPath,
            'url' => $disk->url($primaryPath),
            'file_name' => $primaryFileName,
            'original_name' => $safeOriginalName,
            'mime_type' => $outputMime,
            'extension' => $outputFormat,
            'size' => strlen($encodedPrimary),
            'width' => $primaryImage->width(),
            'height' => $primaryImage->height(),
            'conversions' => $conversions,
            'is_optimized' => true,
        ];
    }

    /**
     * Sanitize user-supplied filename for safe database storage/display.
     * Strips path separators, null bytes, and control characters.
     */
    public static function sanitizeOriginalName(string $name): string
    {
        $clean = str_replace(["\0", '\\', '/'], '', $name);
        $clean = (string) preg_replace('/[\x00-\x1F\x7F]+/u', '', $clean);
        $clean = trim($clean);

        return mb_substr($clean !== '' ? $clean : 'media', 0, 255);
    }

    /**
     * Strictly validate an uploaded image file against MIME, magic bytes,
     * file size, and maximum dimension/pixel limits.
     */
    public function validateImageFile(UploadedFile $file, string $preset = self::PRESET_ARTICLE): string
    {
        if (! $file->isValid()) {
            throw MediaStorageException::invalidUpload('Invalid or corrupted uploaded image.');
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw MediaStorageException::invalidUpload('Uploaded image path is unreadable.');
        }

        return $this->validateLocalImagePath($realPath, $preset);
    }

    /**
     * Strictly validate a local image file path against MIME, magic bytes,
     * file size, and maximum dimension/pixel limits.
     */
    public function validateLocalImagePath(string $realPath, string $preset = self::PRESET_ARTICLE): string
    {
        if ($realPath === '' || ! is_file($realPath)) {
            throw MediaStorageException::invalidUpload('Image file path is unreadable.');
        }

        // File size check (KB)
        $maxKb = (int) config(
            $preset === self::PRESET_AVATAR ? 'media.avatar.max_size' : 'media.image.max_size',
            10240
        );
        $sizeBytes = (int) filesize($realPath);
        if ($sizeBytes <= 0 || $sizeBytes > ($maxKb * 1024)) {
            throw MediaStorageException::invalidUpload("Image size exceeds allowed limit of {$maxKb} KB.");
        }

        // Real MIME type via finfo (never trust client header/extension)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $realMime = strtolower((string) $finfo->file($realPath));
        $allowedMimes = config('media.image.mime_types', ['image/jpeg', 'image/png', 'image/webp']);

        if (! in_array($realMime, $allowedMimes, true)) {
            throw MediaStorageException::invalidUpload("Disallowed image MIME type: {$realMime}.");
        }

        // Magic bytes & dimension validation (anti-fake-image & anti-decompression-bomb)
        if ((bool) config('media.security.scan_fake_image', true)) {
            $imageInfo = @getimagesize($realPath);
            if (! is_array($imageInfo) || empty($imageInfo[0]) || empty($imageInfo[1])) {
                throw MediaStorageException::invalidUpload('File is not a valid image binary.');
            }

            $width = (int) $imageInfo[0];
            $height = (int) $imageInfo[1];
            $maxWidth = (int) config('media.security.max_width', 8000);
            $maxHeight = (int) config('media.security.max_height', 8000);
            $maxPixels = (int) config('media.security.max_pixels', 40000000);

            if ($width <= 0 || $height <= 0 || $width > $maxWidth || $height > $maxHeight || ($width * $height) > $maxPixels) {
                throw MediaStorageException::invalidUpload('Image dimensions exceed security limits.');
            }
        }

        return $realPath;
    }

    /**
     * Resolve configured preset array; falls back to 'article' for unknown names.
     *
     * @return array<string, mixed>
     */
    private function resolvePreset(string $preset): array
    {
        $presets = config('media.presets', []);

        if (isset($presets[$preset]) && is_array($presets[$preset])) {
            return $presets[$preset];
        }

        return is_array($presets[self::PRESET_ARTICLE] ?? null)
            ? $presets[self::PRESET_ARTICLE]
            : [
                'mode' => 'scale_down',
                'width' => 1920,
                'height' => null,
                'target_max_kb' => 300,
                'variants' => [],
            ];
    }

    private function applyResize(ImageInterface $image, string $mode, ?int $width, ?int $height): void
    {
        if ($mode === 'cover' && $width !== null && $height !== null) {
            $image->cover($width, $height);

            return;
        }

        if ($width !== null || $height !== null) {
            $image->scaleDown(width: $width, height: $height);
        }
    }

    private function encodeToTargetSize(ImageInterface $image, string $format, int $targetMaxBytes): string
    {
        $qualityDefault = (int) config('media.security.quality_default', 82);
        $qualityMin = (int) config('media.security.quality_min', 55);

        $quality = $qualityDefault;
        $encoded = $this->encode($image, $format, $quality);

        // Adaptive compression loop to meet target max file size
        while (strlen($encoded) > $targetMaxBytes && $quality > $qualityMin) {
            $quality = max($qualityMin, $quality - 7);
            $encoded = $this->encode($image, $format, $quality);
        }

        return $encoded;
    }

    private function encode(ImageInterface $image, string $format, int $quality): string
    {
        $encoder = $format === 'webp'
            ? new WebpEncoder(quality: $quality)
            : new JpegEncoder(quality: $quality);

        return (string) $image->encode($encoder);
    }

    private function resolveOutputFormat(): string
    {
        $configured = strtolower((string) config('media.security.output_format', 'webp'));

        if ($configured === 'webp' && function_exists('imagewebp')) {
            return 'webp';
        }

        return 'jpg';
    }
}
