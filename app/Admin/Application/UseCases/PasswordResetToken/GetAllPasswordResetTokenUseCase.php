<?php

namespace App\Admin\Application\UseCases\PasswordResetToken;

use App\Admin\Domain\Entities\PasswordResetToken;
use App\Admin\Services\PasswordResetToken\PasswordResetTokenService;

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
