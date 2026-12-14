<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\ActivityLog;

use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ActivityLogViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $userId,
        public readonly string $action,
        public readonly string $modelType,
        public readonly ?string $modelName,
        public readonly int $recordId,
        public readonly ?string $description,
        public readonly ?array $oldValues,
        public readonly ?array $newValues,
        public readonly ?string $ipAddress,
        public readonly ?string $userAgent,
        public readonly string $status,
        public readonly ?string $errorMessage,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(ActivityLogEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            userId: $entity->getUserId(),
            action: $entity->getAction(),
            modelType: $entity->getModelType(),
            modelName: $entity->getModelName(),
            recordId: $entity->getRecordId(),
            description: $entity->getDescription(),
            oldValues: $entity->getOldValues(),
            newValues: $entity->getNewValues(),
            ipAddress: $entity->getIpAddress(),
            userAgent: $entity->getUserAgent(),
            status: $entity->getStatus(),
            errorMessage: $entity->getErrorMessage(),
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
            'action' => $this->action,
            'model_type' => $this->modelType,
            'model_name' => $this->modelName,
            'record_id' => $this->recordId,
            'description' => $this->description,
            'old_values' => $this->oldValues,
            'new_values' => $this->newValues,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'status' => $this->status,
            'error_message' => $this->errorMessage,
            'created_at' => $this->createdAt,
        ];
    }
}
