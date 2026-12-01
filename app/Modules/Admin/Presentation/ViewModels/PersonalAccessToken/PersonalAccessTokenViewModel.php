<?php

namespace App\Modules\Admin\Presentation\ViewModels\PersonalAccessToken;

class PersonalAccessTokenViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $tokenable_type,
        public readonly ?int $tokenable_id,
        public readonly ?string $name,
        public readonly ?string $token_hash,
        public readonly ?array $abilities,
        public readonly ?string $last_used_at,
        public readonly ?string $expires_at,
        public readonly ?string $revoked_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            tokenable_type: $entity->getTokenableType(),
            tokenable_id: $entity->getTokenableId(),
            name: $entity->getName(),
            token_hash: $entity->getTokenHash(),
            abilities: $entity->getAbilities(),
            last_used_at: $entity->getLastUsedAt()?->toDateTimeString(),
            expires_at: $entity->getExpiresAt()?->toDateTimeString(),
            revoked_at: $entity->getRevokedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString()
        );
    }
}
