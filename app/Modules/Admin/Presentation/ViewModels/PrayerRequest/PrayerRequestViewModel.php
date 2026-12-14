<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\PrayerRequest;

use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PrayerRequestViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $requesterBuddhistId,
        public readonly string $requesterName,
        public readonly ?string $requesterPhone,
        public readonly ?string $requesterEmail,
        public readonly string $requestType,
        public readonly string $content,
        public readonly bool $isPublic,
        public readonly string $status,
        public readonly ?string $scheduledDate,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(PrayerRequestEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            requesterBuddhistId: $entity->getRequesterBuddhistId(),
            requesterName: $entity->getRequesterName(),
            requesterPhone: $entity->getRequesterPhone(),
            requesterEmail: $entity->getRequesterEmail(),
            requestType: $entity->getRequestType(),
            content: $entity->getContent(),
            isPublic: $entity->getIsPublic(),
            status: $entity->getStatus(),
            scheduledDate: $entity->getScheduledDate()?->toDateTimeString(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'requester_buddhist_id' => $this->requesterBuddhistId,
            'requester_name' => $this->requesterName,
            'requester_phone' => $this->requesterPhone,
            'requester_email' => $this->requesterEmail,
            'request_type' => $this->requestType,
            'content' => $this->content,
            'is_public' => $this->isPublic,
            'status' => $this->status,
            'scheduled_date' => self::formatNullableDatetime($this->scheduledDate),
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
