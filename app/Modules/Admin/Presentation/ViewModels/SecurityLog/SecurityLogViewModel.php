<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\SecurityLog;

use App\Modules\Admin\Domain\Entities\SecurityLog as SecurityLogEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class SecurityLogViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $userId,
        public readonly string $eventType,
        public readonly ?string $description,
        public readonly ?string $location,
        public readonly ?string $ipAddress,
        public readonly ?string $userAgent,
        public readonly string $device,
        public readonly string $status,
        public readonly string $severity,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(SecurityLogEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            userId: $entity->getUserId(),
            eventType: $entity->getEventType(),
            description: $entity->getDescription(),
            location: $entity->getLocation(),
            ipAddress: $entity->getIpAddress(),
            userAgent: $entity->getUserAgent(),
            device: $entity->getDevice(),
            status: $entity->getStatus(),
            severity: $entity->getSeverity(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'event_type' => $this->eventType,
            'description' => $this->description,
            'location' => $this->location,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'device' => $this->device,
            'status' => $this->status,
            'severity' => $this->severity,
            'created_at' => self::formatNullableDatetime($this->createdAt),
        ];
    }
}
