<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

class CreatePasswordResetTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PasswordResetTokenService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PasswordResetTokenEntity
    {
        $entity = PasswordResetTokenEntity::create(
            email: isset($data['email']) ? (string) $data['email'] : null,
            token: isset($data['token']) ? (string) $data['token'] : null,
            expiresAt: $data['expires_at'] ?? null,
            usedAt: $data['used_at'] ?? null
        );

        return $this->service->create($entity);
    }
}
