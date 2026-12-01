<?php

namespace App\Modules\Admin\Presentation\ViewModels\SecurityLog;

class SecurityLogViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $user_id,
        public readonly ?string $event_type,
        public readonly ?string $description,
        public readonly ?string $location,
        public readonly ?string $ip_address,
        public readonly ?string $user_agent,
        public readonly ?string $device,
        public readonly ?string $status,
        public readonly ?string $severity,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            user_id: $entity->getUserId(),
            event_type: $entity->getEventType(),
            description: $entity->getDescription(),
            location: $entity->getLocation(),
            ip_address: $entity->getIpAddress(),
            user_agent: $entity->getUserAgent(),
            device: $entity->getDevice(),
            status: $entity->getStatus(),
            severity: $entity->getSeverity(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
