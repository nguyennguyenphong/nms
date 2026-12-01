<?php

namespace App\Modules\Admin\Presentation\ViewModels\ActivityLog;

class ActivityLogViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $user_id,
        public readonly ?string $action,
        public readonly ?string $model_type,
        public readonly ?string $model_name,
        public readonly ?int $record_id,
        public readonly ?string $description,
        public readonly ?array $old_values,
        public readonly ?array $new_values,
        public readonly ?string $ip_address,
        public readonly ?string $user_agent,
        public readonly ?string $status,
        public readonly ?string $error_message,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            user_id: $entity->getUserId(),
            action: $entity->getAction(),
            model_type: $entity->getModelType(),
            model_name: $entity->getModelName(),
            record_id: $entity->getRecordId(),
            description: $entity->getDescription(),
            old_values: $entity->getOldValues(),
            new_values: $entity->getNewValues(),
            ip_address: $entity->getIpAddress(),
            user_agent: $entity->getUserAgent(),
            status: $entity->getStatus(),
            error_message: $entity->getErrorMessage(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
