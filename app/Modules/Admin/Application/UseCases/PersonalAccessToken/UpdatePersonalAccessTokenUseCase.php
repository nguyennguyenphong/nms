<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

class UpdatePersonalAccessTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PersonalAccessTokenService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PersonalAccessTokenEntity
    {
        $existing = $this->service->findById($id);
        $entity = PersonalAccessTokenEntity::update(
            id: $existing->getId(),
            tokenableType: isset($data['tokenable_type']) ? (string) $data['tokenable_type'] : $existing->getTokenableType(),
            tokenableId: isset($data['tokenable_id']) ? (int) $data['tokenable_id'] : $existing->getTokenableId(),
            name: isset($data['name']) ? (string) $data['name'] : $existing->getName(),
            tokenHash: isset($data['token_hash']) ? (string) $data['token_hash'] : $existing->getTokenHash(),
            abilities: isset($data['abilities']) ? (array) $data['abilities'] : $existing->getAbilities(),
            lastUsedAt: $data['last_used_at'] ?? $existing->getLastUsedAt(),
            expiresAt: $data['expires_at'] ?? $existing->getExpiresAt(),
            revokedAt: $data['revoked_at'] ?? $existing->getRevokedAt()
        );

        return $this->service->update($entity);
    }
}
