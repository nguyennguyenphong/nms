<?php

namespace App\Modules\Admin\Presentation\ViewModels\PrayerRequest;

class PrayerRequestViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $requester_buddhist_id,
        public readonly ?string $requester_name,
        public readonly ?string $requester_phone,
        public readonly ?string $requester_email,
        public readonly ?string $request_type,
        public readonly ?string $content,
        public readonly ?int $is_public,
        public readonly ?string $status,
        public readonly ?string $scheduled_date,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            requester_buddhist_id: $entity->getRequesterBuddhistId(),
            requester_name: $entity->getRequesterName(),
            requester_phone: $entity->getRequesterPhone(),
            requester_email: $entity->getRequesterEmail(),
            request_type: $entity->getRequestType(),
            content: $entity->getContent(),
            is_public: $entity->getIsPublic(),
            status: $entity->getStatus(),
            scheduled_date: $entity->getScheduledDate()?->toDateTimeString(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
