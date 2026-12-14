<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ActivityLog;

use App\Modules\Admin\Application\Services\ActivityLog\ActivityLogService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ActivityLog as ActivityLogEntity;

class UpdateActivityLogUseCase extends BaseUseCase
{
    public function __construct(protected ActivityLogService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): ActivityLogEntity
    {
        $existing = $this->service->findById($id);
        $entity = ActivityLogEntity::update(
            id: $existing->getId(),
            userId: isset($data['user_id']) ? (int) $data['user_id'] : $existing->getUserId(),
            action: isset($data['action']) ? (string) $data['action'] : $existing->getAction(),
            modelType: isset($data['model_type']) ? (string) $data['model_type'] : $existing->getModelType(),
            modelName: isset($data['model_name']) ? (string) $data['model_name'] : $existing->getModelName(),
            recordId: isset($data['record_id']) ? (int) $data['record_id'] : $existing->getRecordId(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            oldValues: isset($data['old_values']) ? (array) $data['old_values'] : $existing->getOldValues(),
            newValues: isset($data['new_values']) ? (array) $data['new_values'] : $existing->getNewValues(),
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : $existing->getIpAddress(),
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : $existing->getUserAgent(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            errorMessage: isset($data['error_message']) ? (string) $data['error_message'] : $existing->getErrorMessage()
        );

        return $this->service->update($entity);
    }
}
