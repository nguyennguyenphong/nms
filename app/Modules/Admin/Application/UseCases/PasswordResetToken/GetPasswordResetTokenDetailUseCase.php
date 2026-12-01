<?php

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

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
