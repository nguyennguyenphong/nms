<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Exceptions;

use RuntimeException;

final class UnsafeExportTemplateException extends RuntimeException
{
    public static function unsafeDirectiveDetected(): self
    {
        return new self('Unsafe PHP/Blade directive detected in export template.');
    }
}
