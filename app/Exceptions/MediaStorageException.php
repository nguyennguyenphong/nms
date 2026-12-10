<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class MediaStorageException extends RuntimeException
{
    public static function unableToDetermineExtension(): self
    {
        return new self('Unable to determine the uploaded file extension.');
    }

    public static function unableToStoreUploadedFile(): self
    {
        return new self('Unable to store the uploaded media file.');
    }

    public static function invalidExtension(string $extension): self
    {
        return new self("The media file extension [{$extension}] is invalid.");
    }

    public static function unableToStoreGeneratedFile(): self
    {
        return new self('Unable to store the generated media file.');
    }
}
