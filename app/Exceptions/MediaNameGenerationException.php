<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class MediaNameGenerationException extends RuntimeException
{
    public static function exhaustedAttempts(int $maxAttempts, string $directory): self
    {
        return new self(
            sprintf(
                'Unable to generate unique media filename in "%s" after %d attempts.',
                trim($directory, '/'),
                $maxAttempts
            )
        );
    }
}
