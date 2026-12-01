<?php

namespace App\Modules\Admin\Presentation\ViewModels\UserSession;

class UserSessionViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $session_token,
        public readonly ?int $user_id,
        public readonly ?string $ip_address,
        public readonly ?string $user_agent,
        public readonly ?string $device,
        public readonly ?string $last_activity_at,
        public readonly ?string $expires_at,
        public readonly ?string $revoked_at,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            session_token: $entity->getSessionToken(),
            user_id: $entity->getUserId(),
            ip_address: $entity->getIpAddress(),
            user_agent: $entity->getUserAgent(),
            device: $entity->getDevice(),
            last_activity_at: $entity->getLastActivityAt()?->toDateTimeString(),
            expires_at: $entity->getExpiresAt()?->toDateTimeString(),
            revoked_at: $entity->getRevokedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
