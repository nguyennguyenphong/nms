<?php

namespace App\Modules\Admin\Presentation\ViewModels\UserSession;

use App\Modules\Admin\Domain\Entities\UserSession;

class UserSessionViewModel
{
    public function __construct(
        public readonly string $id,
        public readonly string $session_token,
        public readonly ?int $user_id,
        public readonly ?string $ip_address,
        public readonly ?string $user_agent,
        public readonly string $payload,
        public readonly int $last_activity,
        public readonly string $device,
        public readonly string $last_activity_at,
        public readonly ?string $expires_at,
        public readonly ?string $revoked_at,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity(UserSession $entity): self
    {
        return new self(
            id: $entity->getId(),
            session_token: $entity->getSessionToken(),
            user_id: $entity->getUserId(),
            ip_address: $entity->getIpAddress(),
            user_agent: $entity->getUserAgent(),
            payload: $entity->getPayload(),
            last_activity: $entity->getLastActivity(),
            device: $entity->getDevice(),
            last_activity_at: $entity->getLastActivityAt()->toDateTimeString(),
            expires_at: $entity->getExpiresAt()?->toDateTimeString(),
            revoked_at: $entity->getRevokedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
