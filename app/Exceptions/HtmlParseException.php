<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class HtmlParseException extends RuntimeException
{
    public static function unableToParse(): self
    {
        return new self('Unable to parse CKEditor HTML.');
    }

    public static function unableToLocateRoot(): self
    {
        return new self('Unable to locate the CKEditor HTML root.');
    }
}
