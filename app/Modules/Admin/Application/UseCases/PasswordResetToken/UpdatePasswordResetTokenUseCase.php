<?php

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

class UpdatePasswordResetTokenUseCase
{
    protected PasswordResetTokenService $service;

    public function __construct(PasswordResetTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): PasswordResetTokenEntity
    {
        $existing = $this->service->findById($id);
        $entity = PasswordResetTokenEntity::update(
            id: $existing->getId(),
            email: isset($data['email']) ? $data['email'] : $existing->getEmail(),
            token: isset($data['token']) ? $data['token'] : $existing->getToken(),
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : $existing->getExpiresAt(),
            used_at: isset($data['used_at']) ? $data['used_at'] : $existing->getUsedAt()
        );

        return $this->service->update($entity);
    }
}
