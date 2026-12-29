<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Exceptions;

class MediaStorageException extends BusinessException
{
    public static function failedToStore(string $path = ''): self
    {
        $message = $path !== ''
            ? "Failed to store the uploaded file in storage ({$path})."
            : 'Failed to store the uploaded file in storage.';

        return new self($message);
    }

    public static function invalidUpload(string $message = 'Invalid uploaded file.'): self
    {
        return new self($message);
    }
}
