<?php

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use Illuminate\Support\Str;

class CreatePersonalAccessTokenUseCase
{
    protected PersonalAccessTokenService $service;

    public function __construct(PersonalAccessTokenService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PersonalAccessTokenEntity
    {
        $entity = PersonalAccessTokenEntity::create(
            code: (string) Str::uuid7(),
            tokenable_type: isset($data['tokenable_type']) ? $data['tokenable_type'] : null,
            tokenable_id: isset($data['tokenable_id']) ? $data['tokenable_id'] : null,
            name: isset($data['name']) ? $data['name'] : null,
            token_hash: isset($data['token_hash']) ? $data['token_hash'] : null,
            abilities: isset($data['abilities']) ? $data['abilities'] : null,
            last_used_at: isset($data['last_used_at']) ? $data['last_used_at'] : null,
            expires_at: isset($data['expires_at']) ? $data['expires_at'] : null,
            revoked_at: isset($data['revoked_at']) ? $data['revoked_at'] : null
        );

        return $this->service->create($entity);
    }
}
