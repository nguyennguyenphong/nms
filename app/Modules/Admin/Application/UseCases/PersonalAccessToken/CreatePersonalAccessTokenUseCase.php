<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

class CreatePersonalAccessTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PersonalAccessTokenService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PersonalAccessTokenEntity
    {
        $entity = PersonalAccessTokenEntity::create(
            tokenableType: isset($data['tokenable_type']) ? (string) $data['tokenable_type'] : null,
            tokenableId: isset($data['tokenable_id']) ? (int) $data['tokenable_id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            tokenHash: isset($data['token_hash']) ? (string) $data['token_hash'] : null,
            abilities: isset($data['abilities']) ? (array) $data['abilities'] : null,
            lastUsedAt: $data['last_used_at'] ?? null,
            expiresAt: $data['expires_at'] ?? null,
            revokedAt: $data['revoked_at'] ?? null
        );

        return $this->service->create($entity);
    }
}
