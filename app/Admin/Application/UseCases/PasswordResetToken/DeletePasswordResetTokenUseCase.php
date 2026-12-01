<?php

namespace App\Admin\Application\UseCases\PasswordResetToken;

use App\Admin\Services\PasswordResetToken\PasswordResetTokenService;

class DeletePasswordResetTokenUseCase
{
    protected PasswordResetTokenService $service;

    public function __construct(PasswordResetTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
