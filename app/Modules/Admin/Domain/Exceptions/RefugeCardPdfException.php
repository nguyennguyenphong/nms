<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Exceptions;

use RuntimeException;

final class RefugeCardPdfException extends RuntimeException
{
    public static function unableToAllocateTempFile(): self
    {
        return new self('Unable to allocate temporary file for refuge card PDF.');
    }
}
