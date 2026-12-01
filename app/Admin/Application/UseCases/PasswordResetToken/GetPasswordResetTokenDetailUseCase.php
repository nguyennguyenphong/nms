<?php

namespace App\Admin\Application\UseCases\PasswordResetToken;

use App\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;
use App\Admin\Services\PasswordResetToken\PasswordResetTokenService;

class GetPasswordResetTokenDetailUseCase
{
    protected PasswordResetTokenService $service;

    public function __construct(PasswordResetTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): PasswordResetTokenEntity
    {
        return $this->service->findById($id);
    }
}
