<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

class UpdatePasswordResetTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PasswordResetTokenService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PasswordResetTokenEntity
    {
        $existing = $this->service->findById($id);
        $entity = PasswordResetTokenEntity::update(
            id: $existing->getId(),
            email: isset($data['email']) ? (string) $data['email'] : $existing->getEmail(),
            token: isset($data['token']) ? (string) $data['token'] : $existing->getToken(),
            expiresAt: $data['expires_at'] ?? $existing->getExpiresAt(),
            usedAt: $data['used_at'] ?? $existing->getUsedAt()
        );

        return $this->service->update($entity);
    }
}
