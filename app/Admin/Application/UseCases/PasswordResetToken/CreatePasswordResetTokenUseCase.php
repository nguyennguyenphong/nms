<?php

namespace App\Admin\Application\UseCases\PasswordResetToken;

use App\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;
use App\Admin\Services\PasswordResetToken\PasswordResetTokenService;

class CreatePasswordResetTokenUseCase
{
    protected PasswordResetTokenService $service;

    public function __construct(PasswordResetTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PasswordResetTokenEntity
    {
        $entity = PasswordResetTokenEntity::create(
            email: isset($data['email']) ? $data['email'] : null,
            token: isset($data['token']) ? $data['token'] : null,
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : null,
            used_at: isset($data['used_at']) ? $data['used_at'] : null
        );

        return $this->service->create($entity);
    }
}
