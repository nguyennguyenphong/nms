<?php

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Domain\Entities\PasswordResetToken;

class GetAllPasswordResetTokenUseCase
{
    protected PasswordResetTokenService $service;

    public function __construct(PasswordResetTokenService $service)
    {
        $this->service = $service;
    }

    /** @return PasswordResetToken[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
