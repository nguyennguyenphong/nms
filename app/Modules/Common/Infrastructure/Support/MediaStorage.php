<?php

namespace App\Modules\Common\Infrastructure\Support;

use App\Exceptions\MediaStorageException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public const STORAGE_PREFIX = 'storage/';

    public static function toPublicUrl(string $storedPath): string
    {
        return self::STORAGE_PREFIX.ltrim($storedPath, '/');
    }

    public static function cleanPublicPath(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $clean = ltrim(str_replace(self::STORAGE_PREFIX, '', $path), '/');

        return $clean !== '' ? $clean : null;
    }

    public static function deletePublicUrl(?string $path, string $disk = 'public'): bool
    {
        $cleanPath = self::cleanPublicPath($path);
        if ($cleanPath === null) {
            return false;
        }

        return Storage::disk($disk)->delete($cleanPath);
    }

    public static function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $extension = $file->guessExtension();
        if ($extension === null) {
            throw MediaStorageException::unableToDetermineExtension();
        }

        $datedDirectory = self::datedDirectory($directory);
        $filename = MediaNameGenerator::generate($disk, $datedDirectory, $extension);
        $path = $file->storeAs($datedDirectory, $filename, $disk);

        if ($path === false) {
            throw MediaStorageException::unableToStoreUploadedFile();
        }

        return $path;
    }

    public static function put(string $contents, string $directory, string $extension, string $disk = 'public'): string
    {
        $extension = strtolower($extension);
        if (! preg_match('/\A[a-z0-9]{1,10}\z/', $extension)) {
            throw MediaStorageException::invalidExtension($extension);
        }

        $datedDirectory = self::datedDirectory($directory);
        $filename = MediaNameGenerator::generate($disk, $datedDirectory, $extension);
        $path = $datedDirectory.'/'.$filename;

        if (! Storage::disk($disk)->put($path, $contents)) {
            throw MediaStorageException::unableToStoreGeneratedFile();
        }

        return $path;
    }

    private static function datedDirectory(string $directory): string
    {
        $directory = trim($directory, '/');
        $datePath = now()->format('Y/m/d');

        return $directory === '' ? $datePath : $directory.'/'.$datePath;
    }
}
