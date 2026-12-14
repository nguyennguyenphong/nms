<?php

namespace App\Modules\User\Application\Services\User;

use App\Modules\User\Domain\Contracts\QrCodeable;
use App\Modules\User\Domain\ValueObjects\QrCodeOptions;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function generate(
        QrCodeable $entity,
        QrCodeOptions $options = new QrCodeOptions(
            format: 'svg',
        )
    ): string {
        $identifier = $entity->qrCodeIdentifier();

        $directory = sprintf(
            '%s/%s/qr',
            trim($entity->qrCodeBasePath(), '/'),
            $identifier
        );

        $fileName = sprintf(
            '%s%s.%s',
            $options->prefix,
            $identifier,
            $options->format
        );

        $path = "{$directory}/{$fileName}";

        Storage::disk('public')->makeDirectory($directory);

        QrCode::format('svg')
            ->size($options->size)
            ->margin($options->margin)
            ->generate(
                $entity->qrCodePayload(),
                Storage::disk('public')->path($path)
            );

        return $path;
    }
}
