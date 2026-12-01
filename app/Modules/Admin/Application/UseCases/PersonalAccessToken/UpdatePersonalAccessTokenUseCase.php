<?php

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

class UpdatePersonalAccessTokenUseCase
{
    protected PersonalAccessTokenService $service;

    public function __construct(PersonalAccessTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): PersonalAccessTokenEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = PersonalAccessTokenEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            tokenable_type: isset($data['tokenable_type']) ? $data['tokenable_type'] : $existing->getTokenableType(),
            tokenable_id: isset($data['tokenable_id']) ? $data['tokenable_id'] : $existing->getTokenableId(),
            name: isset($data['name']) ? $data['name'] : $existing->getName(),
            token_hash: isset($data['token_hash']) ? $data['token_hash'] : $existing->getTokenHash(),
            abilities: isset($data['abilities']) ? $data['abilities'] : $existing->getAbilities(),
            last_used_at: isset($data['last_used_at']) ? $data['last_used_at'] : $existing->getLastUsedAt(),
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : $existing->getExpiresAt(),
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : $existing->getRevokedAt()
        );

        return $this->service->update($entity);
    }
}
