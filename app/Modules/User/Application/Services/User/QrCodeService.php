<?php

namespace App\Modules\User\Application\Services\User;

use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\User\Domain\Contracts\QrCodeable;
use App\Modules\User\Domain\ValueObjects\QrCodeOptions;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use RuntimeException;

class QrCodeService
{
    public function generate(
        QrCodeable $entity,
        QrCodeOptions $options = new QrCodeOptions(
            format: 'png',
        )
    ): string {
        $directory = trim($entity->qrCodeBasePath(), '/');

        if ($options->format === 'png' && extension_loaded('gd')) {
            $pngContents = $this->renderPngBytes(
                payload: $entity->qrCodePayload(),
                size: $options->size,
                margin: $options->margin,
            );

            return MediaStorage::put($pngContents, $directory, 'png');
        }

        $renderer = new ImageRenderer(
            new RendererStyle($options->size, $options->margin),
            new SvgImageBackEnd
        );
        $svgContents = (new Writer($renderer))->writeString($entity->qrCodePayload());

        return MediaStorage::put($svgContents, $directory, 'svg');
    }

    private function renderPngBytes(string $payload, int $size, int $margin): string
    {
        $qrCode = Encoder::encode($payload, ErrorCorrectionLevel::M());
        $matrix = $qrCode->getMatrix();
        $matrixSize = $matrix->getWidth();

        $totalModules = $matrixSize + ($margin * 2);
        $scale = max(1, (int) floor($size / max(1, $totalModules)));
        $imageSize = $totalModules * $scale;

        $image = imagecreatetruecolor($imageSize, $imageSize);
        if ($image === false) {
            throw new RuntimeException('Failed to allocate GD image for QR code.');
        }

        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        imagefilledrectangle($image, 0, 0, $imageSize - 1, $imageSize - 1, $white);

        for ($y = 0; $y < $matrixSize; $y++) {
            for ($x = 0; $x < $matrixSize; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x1 = ($x + $margin) * $scale;
                    $y1 = ($y + $margin) * $scale;
                    imagefilledrectangle($image, $x1, $y1, $x1 + $scale - 1, $y1 + $scale - 1, $black);
                }
            }
        }

        ob_start();
        imagepng($image);
        $contents = ob_get_clean();
        imagedestroy($image);

        if (! is_string($contents) || $contents === '') {
            throw new RuntimeException('Failed to encode QR PNG image.');
        }

        return $contents;
    }
}
