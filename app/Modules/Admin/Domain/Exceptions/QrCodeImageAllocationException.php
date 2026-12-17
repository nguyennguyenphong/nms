<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Exceptions;

use RuntimeException;

final class QrCodeImageAllocationException extends RuntimeException
{
    public static function allocationFailed(): self
    {
        return new self('Failed to allocate GD image for QR code.');
    }
}
