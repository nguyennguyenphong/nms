<?php

namespace App\Modules\User\Domain\Contracts;

interface QrCodeable
{
    /**
     * QR code identifier
     */
    public function qrCodeIdentifier(): string;

    /**
     * QR code payload
     */
    public function qrCodePayload(): string;

    /**
     * Base directory for QR codes
     * Example: media/users, media/events, media/tickets
     */
    public function qrCodeBasePath(): string;
}
