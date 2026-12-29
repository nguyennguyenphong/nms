<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\User;

use App\Models\User;
use App\Modules\Common\Application\Services\User\UserQrCodeGenerator;

/**
 * Generates base64 personal QR code data URIs for Admin-managed user accounts.
 */
class AdminUserQrCodeService
{
    public function __construct(
        private readonly UserQrCodeGenerator $generator,
    ) {}

    public function generateForUser(
        User $user,
        int $size = 320,
        int $margin = 2,
    ): string {
        return $this->generator->generateBase64ForUser($user, $size, $margin);
    }
}
