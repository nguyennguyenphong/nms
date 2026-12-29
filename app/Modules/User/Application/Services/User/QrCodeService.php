<?php

declare(strict_types=1);

namespace App\Modules\User\Application\Services\User;

use App\Modules\Common\Application\Services\User\UserQrCodeGenerator;
use App\Modules\User\Domain\Contracts\QrCodeable;
use App\Modules\User\Domain\ValueObjects\QrCodeOptions;

class QrCodeService
{
    public function __construct(
        private readonly UserQrCodeGenerator $generator,
    ) {}

    public function generate(
        QrCodeable $entity,
        QrCodeOptions $options = new QrCodeOptions(
            format: 'png',
        )
    ): string {
        return $this->generator->generateBase64(
            payload: $entity->qrCodePayload(),
            size: $options->size,
            margin: $options->margin,
        );
    }
}
