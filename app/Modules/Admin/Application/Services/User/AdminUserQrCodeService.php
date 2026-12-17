<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\User;

use App\Models\User;
use App\Modules\Admin\Domain\Exceptions\QrCodeImageAllocationException;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Generates personal QR code images for Admin-managed user accounts.
 */
class AdminUserQrCodeService
{
    public function generateForUser(
        User $user,
        int $size = 320,
        int $margin = 2,
        string $format = 'png',
    ): string {
        $payload = $user->qrCodePayload();

        if ($format === 'png' && extension_loaded('gd')) {
            $pngContents = $this->renderPngBytes($payload, $size, $margin);

            return MediaStorage::put($pngContents, '', 'png');
        }

        $renderer = new ImageRenderer(
            new RendererStyle($size, $margin),
            new SvgImageBackEnd
        );
        $svgContents = (new Writer($renderer))->writeString($payload);

        return MediaStorage::put($svgContents, '', 'svg');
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
            throw QrCodeImageAllocationException::allocationFailed();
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
            throw QrCodeImageAllocationException::allocationFailed();
        }

        return $contents;
    }
}
