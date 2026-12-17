<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Exceptions;

use RuntimeException;

final class MissingQueryBuilderException extends RuntimeException
{
    public static function beforeHandle(): self
    {
        return new self('Query builder must be set via from() before calling handle().');
    }
}
