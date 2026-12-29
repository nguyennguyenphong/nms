<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\User;

use App\Models\User;
use App\Modules\Admin\Domain\Exceptions\QrCodeImageAllocationException;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Single source of truth for generating base64 QR code data URIs
 * from a user's username.
 */
class UserQrCodeGenerator
{
    public function generateBase64ForUser(
        User $user,
        int $size = 320,
        int $margin = 2,
    ): string {
        $payload = trim((string) $user->username);
        if ($payload === '') {
            throw QrCodeImageAllocationException::allocationFailed();
        }

        return $this->generateBase64($payload, $size, $margin);
    }

    public function generateBase64(
        string $payload,
        int $size = 320,
        int $margin = 2,
    ): string {
        $payload = trim($payload);
        if ($payload === '') {
            throw QrCodeImageAllocationException::allocationFailed();
        }

        if (extension_loaded('gd')) {
            $pngBytes = $this->renderPngBytes($payload, $size, $margin);

            return 'data:image/png;base64,'.base64_encode($pngBytes);
        }

        $renderer = new ImageRenderer(
            new RendererStyle($size, $margin),
            new SvgImageBackEnd,
        );
        $svgContents = (new Writer($renderer))->writeString($payload);

        return 'data:image/svg+xml;base64,'.base64_encode($svgContents);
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
