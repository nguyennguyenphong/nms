<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\UserSession;

use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class UserSessionViewModel extends BaseViewModel
{
    public function __construct(
        public readonly string $id,
        public readonly string $sessionToken,
        public readonly ?int $userId,
        public readonly ?string $ipAddress,
        public readonly ?string $userAgent,
        public readonly string $payload,
        public readonly int $lastActivity,
        public readonly string $device,
        public readonly string $lastActivityAt,
        public readonly ?string $expiresAt,
        public readonly ?string $revokedAt,
        public readonly ?string $createdAt,
    ) {}

    public static function fromEntity(UserSessionEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            sessionToken: $entity->getSessionToken(),
            userId: $entity->getUserId(),
            ipAddress: $entity->getIpAddress(),
            userAgent: $entity->getUserAgent(),
            payload: $entity->getPayload(),
            lastActivity: $entity->getLastActivity(),
            device: $entity->getDevice(),
            lastActivityAt: $entity->getLastActivityAt()->toDateTimeString(),
            expiresAt: $entity->getExpiresAt()?->toDateTimeString(),
            revokedAt: $entity->getRevokedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'session_token' => $this->sessionToken,
            'user_id' => $this->userId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'payload' => $this->payload,
            'last_activity' => $this->lastActivity,
            'device' => $this->device,
            'last_activity_at' => self::formatNullableDatetime($this->lastActivityAt),
            'expires_at' => self::formatNullableDatetime($this->expiresAt),
            'revoked_at' => self::formatNullableDatetime($this->revokedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
        ];
    }
}
