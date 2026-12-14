<?php

namespace App\Modules\User\Domain\ValueObjects;

class QrCodeOptions
{
    public function __construct(
        public readonly int $size = 300,
        public readonly int $margin = 2,
        public readonly string $format = 'png',
        public readonly ?string $prefix = 'QR',
    ) {}
}
