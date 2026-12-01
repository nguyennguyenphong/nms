<?php

namespace App\Helpers;

/**
 * Enterprise Media Helper.
 *
 * Central source of truth for media URL formatting and normalization.
 */
class MediaHelper
{
    /**
     * Default storage disk path prefix.
     */
    public const STORAGE_PREFIX = 'storage/';

    /**
     * Format a media path into a usable URL.
     *
     * Supports:
     * - Relative paths (images/photo.jpg).
     * - Absolute storage paths (storage/images/photo.jpg).
     * - Paths with leading slashes (/images/photo.jpg).
     * - External URLs (https://example.com/photo.jpg).
     *
     * @param string|null $path
     * @return string|null
     */
    public static function formatMediaUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $path = trim($path);

        if ($path === '') {
            return null;
        }

        // Preserve external URLs.
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Normalize path.
        $clean = ltrim($path, '/');

        if (! str_starts_with($clean, self::STORAGE_PREFIX)) {
            $clean = self::STORAGE_PREFIX . $clean;
        }

        return '/' . $clean;
    }
}
