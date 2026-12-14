<?php

namespace App\Modules\Common\Infrastructure\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaNameGenerator
{
    /**
     * Generate a unique media filename.
     *
     *
     * @throws RuntimeException
     */
    public static function generate(
        string $disk,
        string $directory,
        string $extension,
        int $maxAttempts = 5
    ): string {
        $extension = strtolower($extension);

        for ($i = 0; $i < $maxAttempts; $i++) {
            $filename = self::makeName($extension);

            if (! Storage::disk($disk)->exists(
                trim($directory, '/').'/'.$filename
            )) {
                return $filename;
            }
        }

        throw new RuntimeException('Unable to generate unique media filename.');
    }

    /**
     * Generate a media filename (40 random alphanumeric characters matching Laravel's hashName standard).
     */
    protected static function makeName(string $extension): string
    {
        return Str::random(40).'.'.$extension;
    }
}
