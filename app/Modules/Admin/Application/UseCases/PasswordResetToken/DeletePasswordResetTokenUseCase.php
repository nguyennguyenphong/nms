<?php

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;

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
